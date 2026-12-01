<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MotorController extends Controller
{
    public function index(): View
    {
        $motors = Motor::latest()->paginate(10);

        return view('admin.motors.index', [
            'motors' => $motors,
        ]);
    }

    public function create(): View
    {
        return view('admin.motors.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:100'],
            'cc' => ['required', 'integer', 'min:50'],
            'transmission' => ['required', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_day' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug(
            $validated['brand'] . '-' . $validated['name']
        );

        // Pastikan slug unik
        $originalSlug = $slug;
        $counter = 1;

        while (Motor::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('motors', 'public');
        }

        $validated['slug'] = $slug;
        $validated['status'] = $request->boolean('status');

        Motor::create($validated);

        return redirect()
            ->route('admin.motors.index')
            ->with('success', 'Motor berhasil ditambahkan.');
    }

    public function edit(Motor $motor): View
    {
        return view('admin.motors.edit', [
            'motor' => $motor,
        ]);
    }

    public function update(
        Request $request,
        Motor $motor
    ): RedirectResponse {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:100'],
            'cc' => ['required', 'integer', 'min:50'],
            'transmission' => ['required', 'string', 'max:50'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_day' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
        ]);

        if (
            $motor->brand !== $validated['brand'] ||
            $motor->name !== $validated['name']
        ) {
            $slug = Str::slug(
                $validated['brand'] . '-' . $validated['name']
            );

            $originalSlug = $slug;
            $counter = 1;

            while (
                Motor::where('slug', $slug)
                    ->where('id', '!=', $motor->id)
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $validated['slug'] = $slug;
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->store('motors', 'public');
        }

        $validated['status'] = $request->boolean('status');

        $motor->update($validated);

        return redirect()
            ->route('admin.motors.index')
            ->with('success', 'Data motor berhasil diperbarui.');
    }

    public function destroy(Motor $motor): RedirectResponse
    {
        if ($motor->bookings()->exists()) {
            return redirect()
                ->route('admin.motors.index')
                ->with(
                    'error',
                    'Motor tidak dapat dihapus karena sudah memiliki riwayat booking.'
                );
        }

        $motor->delete();

        return redirect()
            ->route('admin.motors.index')
            ->with('success', 'Motor berhasil dihapus.');
    }

    public function toggleStatus(Motor $motor): RedirectResponse
    {
        $motor->update([
            'status' => !$motor->status,
        ]);

        return redirect()
            ->route('admin.motors.index')
            ->with(
                'success',
                'Status motor berhasil diperbarui.'
            );
    }
}