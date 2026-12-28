<?php

namespace App\Http\Controllers\Admin;

use App\Data\ProductCatalog;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    public const MAX_EXTRA_GALLERY_PHOTOS = 4;

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categories = ProductCatalog::categories();
        $activeCategory = (string) $request->query('kategori', '');
        if (! array_key_exists($activeCategory, $categories)) {
            $activeCategory = '';
        }
        $onlyFeatured = $request->boolean('unggulan');

        $products = Product::query()
            ->when($activeCategory !== '', function (Builder $query) use ($activeCategory): void {
                $query->where('category', $activeCategory);
            })
            ->when($onlyFeatured, function (Builder $query): void {
                $query->where('featured', true);
            })
            ->when($search !== '', function (Builder $query) use ($search): void {
                $search = '%'.$search.'%';

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', $search)
                        ->orWhere('subtitle', 'like', $search)
                        ->orWhere('category_label', 'like', $search);
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categoryCounts = Product::query()
            ->selectRaw('category, COUNT(*) as aggregate')
            ->groupBy('category')
            ->pluck('aggregate', 'category')
            ->all();

        $totalProducts = array_sum($categoryCounts);
        $featuredCount = Product::query()->where('featured', true)->count();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
            'activeCategory' => $activeCategory,
            'onlyFeatured' => $onlyFeatured,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'totalProducts' => $totalProducts,
            'featuredCount' => $featuredCount,
            'newProduct' => new Product,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProductData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $request->file('image')->store('products', 'public');
        $data['gallery'] = $this->storeGalleryUploads($request);

        Product::query()->create($data);

        return to_route('admin.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedProductData($request, $product);
        $oldImage = $product->image;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        $existingGallery = array_values(array_filter(
            (array) ($product->gallery ?? []),
            static fn ($path): bool => is_string($path) && trim($path) !== ''
        ));

        $removePaths = array_values(array_filter(
            (array) $request->input('remove_gallery', []),
            static fn ($path): bool => is_string($path) && trim($path) !== ''
        ));

        $keptGallery = array_values(array_diff($existingGallery, $removePaths));
        $removedGallery = array_values(array_intersect($existingGallery, $removePaths));
        $uploadedFiles = $this->uploadedGalleryFiles($request);

        if (count($keptGallery) + count($uploadedFiles) > self::MAX_EXTRA_GALLERY_PHOTOS) {
            throw ValidationException::withMessages([
                'gallery' => 'Maksimal '.self::MAX_EXTRA_GALLERY_PHOTOS.' foto tambahan (total 5 foto per produk).',
            ]);
        }

        $newGalleryPaths = [];
        foreach ($uploadedFiles as $file) {
            $newGalleryPaths[] = $file->store('products', 'public');
        }

        $data['gallery'] = array_values(array_merge($keptGallery, $newGalleryPaths));

        $product->update($data);

        if (isset($data['image']) && Str::startsWith($oldImage, 'products/')) {
            Storage::disk('public')->delete($oldImage);
        }

        foreach ($removedGallery as $removedPath) {
            if (Str::startsWith($removedPath, 'products/')) {
                Storage::disk('public')->delete($removedPath);
            }
        }

        return to_route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (Str::startsWith($product->image, 'products/')) {
            Storage::disk('public')->delete($product->image);
        }

        foreach ((array) ($product->gallery ?? []) as $galleryPath) {
            if (is_string($galleryPath) && Str::startsWith($galleryPath, 'products/')) {
                Storage::disk('public')->delete($galleryPath);
            }
        }

        $product->delete();

        return to_route('admin.products.index')->with('status', 'Produk berhasil dihapus.');
    }

    public function toggleFeatured(Product $product): RedirectResponse
    {
        $product->update(['featured' => ! $product->featured]);

        return back()->with('status', $product->featured
            ? 'Produk ditandai sebagai unggulan.'
            : 'Produk dihapus dari daftar unggulan.');
    }

    private function validatedProductData(Request $request, ?Product $product = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(ProductCatalog::categories()))],
            'subtitle' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => [$product ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery' => ['nullable', 'array', 'max:'.self::MAX_EXTRA_GALLERY_PHOTOS],
            'gallery.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['string', 'max:500'],
            'image_position_x' => ['nullable', 'integer', 'min:0', 'max:100'],
            'image_position_y' => ['nullable', 'integer', 'min:0', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'specs' => ['nullable', 'array', 'max:12'],
            'specs.*.name' => ['nullable', 'string', 'max:80'],
            'specs.*.value' => ['nullable', 'string', 'max:255'],
        ]);

        $specs = [];

        foreach ($data['specs'] ?? [] as $index => $spec) {
            $name = trim((string) ($spec['name'] ?? ''));
            $value = trim((string) ($spec['value'] ?? ''));

            if ($name === '' && $value === '') {
                continue;
            }

            if ($name === '' || $value === '') {
                throw ValidationException::withMessages([
                    "specs.{$index}.name" => 'Isi nama dan nilai untuk setiap spesifikasi.',
                ]);
            }

            $specs[$name] = $value;
        }

        unset($data['gallery'], $data['remove_gallery']);

        $data['category_label'] = ProductCatalog::categories()[$data['category']];
        $data['featured'] = $request->boolean('featured');
        $data['image_position_x'] = (int) ($data['image_position_x'] ?? $product?->image_position_x ?? 50);
        $data['image_position_y'] = (int) ($data['image_position_y'] ?? $product?->image_position_y ?? 50);
        $data['specs'] = $specs;

        return $data;
    }

    /**
     * @return array<int, \Illuminate\Http\UploadedFile>
     */
    private function uploadedGalleryFiles(Request $request): array
    {
        $files = $request->file('gallery', []);

        if (! is_array($files)) {
            return $files ? [$files] : [];
        }

        return array_values(array_filter($files));
    }

    /**
     * @return array<int, string>
     */
    private function storeGalleryUploads(Request $request): array
    {
        $paths = [];

        foreach ($this->uploadedGalleryFiles($request) as $file) {
            $paths[] = $file->store('products', 'public');
        }

        return $paths;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'produk';
        $slug = Str::substr($base, 0, 180);
        $suffix = 2;

        while (Product::query()->where('slug', $slug)->exists()) {
            $ending = '-'.$suffix++;
            $slug = Str::substr($base, 0, 180 - strlen($ending)).$ending;
        }

        return $slug;
    }
}
