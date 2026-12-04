<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Item Code *</label>
        <input type="text" name="itemcode" value="{{ old('itemcode', $item->itemcode ?? '') }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        @error('itemcode') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <div class="flex items-center justify-between mb-1">
            <label class="block text-sm font-medium text-slate-700">UOM *</label>
            <a href="{{ route('uoms.create') }}" target="_blank" class="text-xs text-hull-700 hover:underline">+ Add UOM</a>
        </div>
        <select name="uom" required class="w-full h-10 rounded-md border border-slate-300 bg-white px-3 text-sm">
            <option value="">Select UOM</option>
            @foreach ($uoms as $u)
                <option value="{{ $u->name }}" @selected(old('uom', $item->uom ?? '') == $u->name)>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>
        @error('uom') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium text-slate-700 mb-1">Item Name *</label>
        <input type="text" name="itemname" value="{{ old('itemname', $item->itemname ?? '') }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm">
        @error('itemname') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Unit Price *</label>
        <input type="number" step="0.01" min="0" name="unitprice" value="{{ old('unitprice', $item->unitprice ?? '0.00') }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm text-right tabular-nums">
        @error('unitprice') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Selling Price *</label>
        <input type="number" step="0.01" min="0" name="sellingprice" value="{{ old('sellingprice', $item->sellingprice ?? '0.00') }}" required class="w-full h-10 rounded-md border border-slate-300 px-3 text-sm text-right tabular-nums">
        @error('sellingprice') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>