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
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $search = '%'.$search.'%';

                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', $search)
                        ->orWhere('category_label', 'like', $search);
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
            'categories' => ProductCatalog::categories(),
            'newProduct' => new Product,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProductData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['image'] = $request->file('image')->store('products', 'public');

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

        $product->update($data);

        if (isset($data['image']) && Str::startsWith($oldImage, 'products/')) {
            Storage::disk('public')->delete($oldImage);
        }

        return to_route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if (Str::startsWith($product->image, 'products/')) {
            Storage::disk('public')->delete($product->image);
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

        $data['category_label'] = ProductCatalog::categories()[$data['category']];
        $data['featured'] = $request->boolean('featured');
        $data['image_position_x'] = (int) ($data['image_position_x'] ?? $product?->image_position_x ?? 50);
        $data['image_position_y'] = (int) ($data['image_position_y'] ?? $product?->image_position_y ?? 50);
        $data['specs'] = $specs;

        return $data;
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