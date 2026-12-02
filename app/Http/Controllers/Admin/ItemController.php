<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ItemCondition;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreItemRequest;
use App\Http\Requests\Admin\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Room;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $roomId = $request->query('room_id');
        $selectedRoomId = is_string($roomId) && ctype_digit($roomId) ? $roomId : null;
        $categoryId = $request->query('category_id');
        $selectedCategoryId = is_string($categoryId) && ctype_digit($categoryId) ? $categoryId : null;
        $condition = $request->query('condition');
        $selectedCondition = is_string($condition) && ItemCondition::tryFrom($condition) !== null ? $condition : null;

        return view('admin.items.index', [
            'items' => Item::query()
                ->with(['category', 'room.building', 'room.rayon.pembimbing', 'room.pj'])
                ->when($selectedRoomId !== null, fn (Builder $query) => $query->where('room_id', $selectedRoomId))
                ->when($selectedCategoryId !== null, fn (Builder $query) => $query->where('category_id', $selectedCategoryId))
                ->when($selectedCondition !== null, fn (Builder $query) => $query->where('condition', $selectedCondition))
                ->orderBy('inventory_code')
                ->get(),
            'rooms' => Room::query()->with('building')->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'conditions' => ItemCondition::cases(),
            'selectedRoomId' => $selectedRoomId,
            'selectedCategoryId' => $selectedCategoryId,
            'selectedCondition' => $selectedCondition,
        ]);
    }

    public function create(): View
    {
        return view('admin.items.form', $this->formData(new Item));
    }

    public function store(StoreItemRequest $request): RedirectResponse
    {
        $attributes = $request->validated();
        unset($attributes['photo']);

        $photoPath = $this->storePhoto($request);

        if ($request->hasFile('photo') && $photoPath === null) {
            return back()
                ->withInput()
                ->withErrors(['photo' => 'Foto barang gagal disimpan. Silakan coba kembali.']);
        }

        if ($photoPath !== null) {
            $attributes['photo_url'] = $photoPath;
        }

        try {
            DB::transaction(function () use ($attributes): void {
                Item::query()->create($attributes);
            });
        } catch (Throwable $exception) {
            $this->deletePhoto($photoPath);

            throw $exception;
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'room.building', 'room.rayon.pembimbing', 'room.pj']);

        return view('admin.items.show', [
            'item' => $item,
            'photoUrl' => $item->photo_url !== null ? Storage::disk('public')->url($item->photo_url) : null,
        ]);
    }

    public function edit(Item $item): View
    {
        return view('admin.items.form', $this->formData($item));
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse
    {
        $attributes = $request->validated();
        unset($attributes['photo']);

        $newPhotoPath = $this->storePhoto($request);

        if ($request->hasFile('photo') && $newPhotoPath === null) {
            return back()
                ->withInput()
                ->withErrors(['photo' => 'Foto barang gagal disimpan. Silakan coba kembali.']);
        }

        $oldPhotoPath = $item->photo_url;

        if ($newPhotoPath !== null) {
            $attributes['photo_url'] = $newPhotoPath;
        }

        try {
            DB::transaction(function () use ($item, $attributes): void {
                $item->update($attributes);
            });
        } catch (Throwable $exception) {
            $this->deletePhoto($newPhotoPath);

            throw $exception;
        }

        if ($newPhotoPath !== null) {
            $this->deletePhoto($oldPhotoPath);
        }

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->reports()->exists()) {
            return redirect()
                ->route('admin.items.index')
                ->with('error', 'Barang tidak dapat dihapus karena masih digunakan oleh laporan.');
        }

        DB::transaction(function () use ($item): void {
            $item->delete();
        });

        $this->deletePhoto($item->photo_url);

        return redirect()
            ->route('admin.items.index')
            ->with('success', 'Barang berhasil dihapus.');
    }

    /**
     * @return array{
     *     item: Item,
     *     rooms: Collection<int, Room>,
     *     categories: Collection<int, Category>,
     *     conditions: list<ItemCondition>,
     *     photoUrl: string|null
     * }
     */
    private function formData(Item $item): array
    {
        return [
            'item' => $item,
            'rooms' => Room::query()->with('building')->orderBy('name')->get(),
            'categories' => Category::query()->orderBy('name')->get(),
            'conditions' => ItemCondition::cases(),
            'photoUrl' => $item->photo_url !== null ? Storage::disk('public')->url($item->photo_url) : null,
        ];
    }

    private function storePhoto(StoreItemRequest|UpdateItemRequest $request): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $photoPath = $request->file('photo')->storePublicly('items', 'public');

        return is_string($photoPath) ? $photoPath : null;
    }

    private function deletePhoto(?string $photoPath): void
    {
        if ($photoPath !== null && Storage::disk('public')->exists($photoPath) && ! Storage::disk('public')->delete($photoPath)) {
            throw new RuntimeException('Foto barang gagal dihapus dari penyimpanan.');
        }
    }
}
