<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->search($request->query('search'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(['status' => Product::STATUS_RILIS]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $this->handleFiles($request, $data);

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        $this->handleFiles($request, $data, $product);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->cover_image) {
            Storage::disk('public')->delete($product->cover_image);
        }
        foreach ((array) $product->screenshots as $path) {
            Storage::disk('public')->delete($path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:rilis,segera'],
            'itch_url' => ['nullable', 'url', 'max:255', 'required_if:status,rilis'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'controls' => ['nullable', 'string', 'max:500'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'screenshots' => ['nullable', 'array', 'max:3'],
            'screenshots.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_screenshots' => ['nullable', 'boolean'],
        ], [
            'title.required' => 'Judul wajib diisi.',
            'category_id.required' => 'Pilih kategori.',
            'category_id.exists' => 'Kategori tidak valid.',
            'status.in' => 'Status harus Rilis atau Segera Hadir.',
            'itch_url.required_if' => 'Link itch.io wajib diisi untuk produk berstatus Rilis.',
            'itch_url.url' => 'Link itch.io harus berupa URL yang valid (diawali https://).',
            'github_url.url' => 'Link GitHub harus berupa URL yang valid (diawali https://).',
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Cover harus berformat JPG, PNG, atau WEBP.',
            'cover.max' => 'Ukuran cover maksimal 2 MB.',
            'screenshots.max' => 'Screenshot maksimal 3 gambar.',
            'screenshots.*.image' => 'Screenshot harus berupa gambar.',
            'screenshots.*.mimes' => 'Screenshot harus berformat JPG, PNG, atau WEBP.',
            'screenshots.*.max' => 'Ukuran tiap screenshot maksimal 2 MB.',
        ]);
    }

    private function handleFiles(Request $request, array &$data, ?Product $product = null): void
    {
        if ($request->hasFile('cover')) {
            if ($product && $product->cover_image) {
                Storage::disk('public')->delete($product->cover_image);
            }
            $data['cover_image'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('screenshots')) {
            if ($product) {
                foreach ((array) $product->screenshots as $old) {
                    Storage::disk('public')->delete($old);
                }
            }
            $data['screenshots'] = collect($request->file('screenshots'))
                ->map(fn ($file) => $file->store('screenshots', 'public'))
                ->all();
        } elseif ($product && $request->boolean('remove_screenshots')) {
            foreach ((array) $product->screenshots as $old) {
                Storage::disk('public')->delete($old);
            }
            $data['screenshots'] = null;
        } else {
            unset($data['screenshots']);
        }

        unset($data['cover'], $data['remove_screenshots']);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'gim';
        $slug = $base;
        $i = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
