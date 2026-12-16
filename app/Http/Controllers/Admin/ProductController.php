<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|string',
            'description' => 'nullable|string',
            'media' => 'nullable|array',
            'media.*' => 'nullable|url',
            'tags' => 'nullable|string',
            'is_featured' => 'boolean',
            'is_sold' => 'boolean',
        ]);

        $category = Category::findOrFail($request->category_id);
        $specs = [];

        // Parse specifications based on Category type
        if ($category->type === 'record') {
            // Tracklist parsing
            $rawTracks = $request->input('tracklist', []);
            $tracklist = [];
            foreach ($rawTracks as $t) {
                if (!empty($t['position']) || !empty($t['title'])) {
                    $tracklist[] = [
                        'position' => $t['position'] ?? '',
                        'title' => $t['title'] ?? '',
                        'duration' => $t['duration'] ?? '',
                    ];
                }
            }

            $specs = [
                'artist' => $request->input('artist'),
                'album' => $request->input('album'),
                'label' => $request->input('label'),
                'catalog_number' => $request->input('catalog_number'),
                'year' => (int)$request->input('year'),
                'country' => $request->input('country'),
                'format' => array_map('trim', explode(',', $request->input('format', ''))),
                'genre' => array_map('trim', explode(',', $request->input('genre', ''))),
                'style' => array_map('trim', explode(',', $request->input('style', ''))),
                'media_grading' => $request->input('media_grading'),
                'sleeve_grading' => $request->input('sleeve_grading'),
                'matrix_runout' => $request->input('matrix_runout'),
                'notes' => $request->input('notes'),
                'tracklist' => $tracklist,
            ];
        } else {
            $specs = [
                'era' => $request->input('era'),
                'origin' => $request->input('origin'),
                'material' => array_map('trim', explode(',', $request->input('material', ''))),
                'dimensions' => [
                    'height' => $request->input('dimension_height'),
                    'width' => $request->input('dimension_width'),
                    'depth' => $request->input('dimension_depth'),
                    'weight' => $request->input('dimension_weight'),
                ],
                'provenance' => $request->input('provenance'),
                'spiritual_significance' => $request->input('spiritual_significance'),
                'condition_details' => $request->input('condition_details'),
                'ritual_care_instructions' => $request->input('ritual_care_instructions'),
                'authenticity_cert' => $request->has('authenticity_cert'),
            ];
        }

        // Process tags
        $tagsList = $request->filled('tags') 
            ? array_map('trim', explode(',', $request->input('tags'))) 
            : [];

        $mediaUrls = [];

        // Handle file uploads
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                if ($file->isValid()) {
                    $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads'), $filename);
                    $mediaUrls[] = '/uploads/' . $filename;
                }
            }
        }

        // Media URLs filter from inputs
        $textUrls = array_values(array_filter($request->input('media', [])));
        $mediaUrls = array_merge($mediaUrls, $textUrls);

        if (empty($mediaUrls)) {
            $mediaUrls = ['https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800'];
        }

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'condition' => $request->condition,
            'media' => $mediaUrls,
            'specs' => $specs,
            'tags' => $tagsList,
            'is_featured' => $request->has('is_featured'),
            'is_sold' => $request->has('is_sold'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Relik produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'condition' => 'required|string',
            'description' => 'nullable|string',
            'media' => 'nullable|array',
            'tags' => 'nullable|string',
        ]);

        $category = Category::findOrFail($request->category_id);
        $specs = [];

        if ($category->type === 'record') {
            $rawTracks = $request->input('tracklist', []);
            $tracklist = [];
            foreach ($rawTracks as $t) {
                if (!empty($t['position']) || !empty($t['title'])) {
                    $tracklist[] = [
                        'position' => $t['position'] ?? '',
                        'title' => $t['title'] ?? '',
                        'duration' => $t['duration'] ?? '',
                    ];
                }
            }

            $specs = [
                'artist' => $request->input('artist'),
                'album' => $request->input('album'),
                'label' => $request->input('label'),
                'catalog_number' => $request->input('catalog_number'),
                'year' => (int)$request->input('year'),
                'country' => $request->input('country'),
                'format' => is_array($request->input('format')) ? $request->input('format') : array_map('trim', explode(',', $request->input('format', ''))),
                'genre' => is_array($request->input('genre')) ? $request->input('genre') : array_map('trim', explode(',', $request->input('genre', ''))),
                'style' => is_array($request->input('style')) ? $request->input('style') : array_map('trim', explode(',', $request->input('style', ''))),
                'media_grading' => $request->input('media_grading'),
                'sleeve_grading' => $request->input('sleeve_grading'),
                'matrix_runout' => $request->input('matrix_runout'),
                'notes' => $request->input('notes'),
                'tracklist' => $tracklist,
            ];
        } else {
            $specs = [
                'era' => $request->input('era'),
                'origin' => $request->input('origin'),
                'material' => is_array($request->input('material')) ? $request->input('material') : array_map('trim', explode(',', $request->input('material', ''))),
                'dimensions' => [
                    'height' => $request->input('dimension_height'),
                    'width' => $request->input('dimension_width'),
                    'depth' => $request->input('dimension_depth'),
                    'weight' => $request->input('dimension_weight'),
                ],
                'provenance' => $request->input('provenance'),
                'spiritual_significance' => $request->input('spiritual_significance'),
                'condition_details' => $request->input('condition_details'),
                'ritual_care_instructions' => $request->input('ritual_care_instructions'),
                'authenticity_cert' => $request->has('authenticity_cert'),
            ];
        }

        $tagsList = $request->filled('tags') 
            ? (is_array($request->input('tags')) ? $request->input('tags') : array_map('trim', explode(',', $request->input('tags')))) 
            : [];

        $mediaUrls = [];

        // Handle file uploads
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                if ($file->isValid()) {
                    $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads'), $filename);
                    $mediaUrls[] = '/uploads/' . $filename;
                }
            }
        }

        // Handle URL inputs
        $textUrls = array_values(array_filter($request->input('media', [])));
        $mediaUrls = array_merge($mediaUrls, $textUrls);

        if (empty($mediaUrls)) {
            $mediaUrls = $product->media ?? ['https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800'];
        }

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'condition' => $request->condition,
            'media' => $mediaUrls,
            'specs' => $specs,
            'tags' => $tagsList,
            'is_featured' => $request->has('is_featured'),
            'is_sold' => $request->has('is_sold'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Relik produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Relik produk berhasil dihapus.');
    }
}
