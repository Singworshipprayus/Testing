<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MerchItem;
use App\Models\MerchOrder;
use App\Services\EmailProducer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MerchController extends Controller
{
    public function index(Request $request)
    {
        $query = MerchItem::latest();

        if ($request->filled('is_active')) {
            $query->where('is_active', (bool) $request->is_active);
        }

        return view('admin.merch.index', [
            'items' => $query->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'currency'    => ['required', 'string', 'max:10'],
            'type'        => ['nullable', 'in:physical,digital'],
            'image'       => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store(
                'merch',
                'public'
            );
        }

        MerchItem::create([
            'name'        => $data['title'],
            'slug'        => Str::slug($data['title']),
            'description' => $data['description'] ?? null,
            'image_path'  => $imagePath,
            'price'       => $data['price'],
            'currency'    => $data['currency'],
            'type'        => $data['type'] ?? 'physical',
            'is_active'   => true,
        ]);

        return redirect()
            ->route('admin.merch.index')
            ->with('success', 'Merch item created successfully.');
    }

    public function edit(MerchItem $merchItem)
    {
        return view('admin.merch.edit', [
            'item' => $merchItem,
        ]);
    }

    public function update(Request $request, MerchItem $merchItem)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'currency'    => ['required', 'string', 'max:10'],
            'type'        => ['required', 'in:physical,digital'],
            'is_active'   => ['required', 'boolean'],
            'image'       => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            if ($merchItem->image_path) {
                Storage::disk('public')->delete($merchItem->image_path);
            }

            $merchItem->image_path = $request->file('image')->store(
                'merch',
                'public'
            );
        }

        $merchItem->update([
            'name'        => $data['title'],
            'slug'        => Str::slug($data['title']),
            'description' => $data['description'] ?? null,
            'price'       => $data['price'],
            'currency'    => $data['currency'],
            'type'        => $data['type'],
            'is_active'   => $data['is_active'],
        ]);

        return redirect()
            ->route('admin.merch.index')
            ->with('success', 'Merch item updated.');
    }

    public function toggle(MerchItem $merchItem)
    {
        $merchItem->update([
            'is_active' => ! $merchItem->is_active,
        ]);

        return back()->with('success', 'Merch availability updated.');
    }

    public function orders(Request $request)
    {
        $query = MerchOrder::with([
            'merchItem',
            'supportTransaction.user',
            'supportTransaction.paymentMethod',
            'supportTransaction.paymentDetail',
        ])->latest();

        if ($request->filled('status')) {
            $query->whereHas('supportTransaction', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        return view('admin.merch.orders', [
            'orders' => $query->get(),
        ]);
    }

    public function verifyOrder(MerchOrder $order)
    {
        DB::transaction(function () use ($order) {
            $order->supportTransaction->update([
                'status'               => 'verified',
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);
        });

        $user = $order->supportTransaction?->user;

        if ($user) {
            EmailProducer::system([
                'to_email' => $user->email,
                'to_name'  => $user->name,
                'subject'  => 'Your merch order has been approved',
                'body_html'=> view('emails.system.merch-verified', [
                    'order' => $order,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Merch order verified.');
    }

    public function rejectOrder(MerchOrder $order)
    {
        DB::transaction(function () use ($order) {
            $order->supportTransaction->update([
                'status'               => 'rejected',
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);
        });

        $user = $order->supportTransaction?->user;

        if ($user) {
            EmailProducer::system([
                'to_email' => $user->email,
                'to_name'  => $user->name,
                'subject'  => 'Your merch order was not approved',
                'body_html'=> view('emails.system.merch-rejected', [
                    'order' => $order,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Merch order rejected.');
    }

    public function destroy(MerchItem $merchItem)
    {
        if ($merchItem->image_path) {
            Storage::disk('public')->delete($merchItem->image_path);
        }

        $merchItem->delete();

        return redirect()
            ->route('admin.merch.index')
            ->with('success', 'Merch item deleted successfully.');
    }
}
