<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\ExcelExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function export(ExcelExportService $excelExportService): BinaryFileResponse
    {
        $categories = Category::query()
            ->withCount(['items', 'reports'])
            ->orderBy('name')
            ->get();

        $rows = $categories->values()->map(fn (Category $category, int $index): array => [
            $index + 1,
            $category->name,
            $category->description ?: '—',
            (int) $category->items_count,
            (int) $category->reports_count,
        ]);

        return $excelExportService->download(
            filename: 'data-kategori-'.now()->format('Y-m-d').'.xlsx',
            sheetName: 'Kategori',
            headers: ['No', 'Nama Kategori', 'Deskripsi', 'Jumlah Barang', 'Jumlah Laporan'],
            rows: $rows,
            columnWidths: [
                1 => 6.0,
                2 => 26.0,
                3 => 44.0,
                4 => 16.0,
                5 => 16.0,
            ],
        );
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', ['category' => $category]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->items()->exists() || $category->reports()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang atau laporan.');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
