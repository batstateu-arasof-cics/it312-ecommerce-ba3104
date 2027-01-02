<?php

namespace App\Modules\Users\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Users\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        return view('users::addresses.index', compact('addresses'));
    }

    public function create(): View
    {
        return view('users::addresses.create', [
            'address' => new Address,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $user = $request->user();

        DB::transaction(function () use ($request, $user, $data): void {
            $makeDefault = $request->boolean('is_default') || ! $user->addresses()->exists();

            if ($makeDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create($data + ['is_default' => $makeDefault]);
        });

        return redirect()->route('addresses.index')->with('success', 'Address added.');
    }

    public function edit(Request $request, Address $address): View
    {
        $this->ensureOwner($request, $address);

        return view('users::addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        $this->ensureOwner($request, $address);
        $data = $this->validatedData($request);
        $user = $request->user();

        DB::transaction(function () use ($request, $user, $address, $data): void {
            $makeDefault = $request->boolean('is_default');

            if ($makeDefault) {
                $user->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
            }

            $address->update($data + ['is_default' => $makeDefault]);
        });

        return redirect()->route('addresses.index')->with('success', 'Address updated.');
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->ensureOwner($request, $address);
        $user = $request->user();

        DB::transaction(function () use ($user, $address): void {
            $wasDefault = $address->is_default;
            $address->delete();

            if ($wasDefault) {
                $next = $user->addresses()->latest('id')->first();
                if ($next) {
                    $next->update(['is_default' => true]);
                }
            }
        });

        return redirect()->route('addresses.index')->with('success', 'Address deleted.');
    }

    public function setDefault(Request $request, Address $address): RedirectResponse
    {
        $this->ensureOwner($request, $address);
        $user = $request->user();

        DB::transaction(function () use ($user, $address): void {
            $user->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return redirect()->route('addresses.index')->with('success', 'Default address updated.');
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'recipient' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'street' => ['required', 'string', 'max:255'],
            'barangay' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'region' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
        ]);
    }

    private function ensureOwner(Request $request, Address $address): void
    {
        abort_if($address->user_id !== $request->user()->id, 403);
    }
}
