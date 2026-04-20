<div class="border rounded-md border-[#ddd] p-[15px] lg:p-5">
    <h3 class="text-[#000] font-bold text-base leading-5 mb-[15px]">
        Billing information
    </h3>
    <div class="mb-[15px]">
        <label for="{{$methodData->gateway_key}}_card_first_name" class="text-[#333] text-xs font-bold">First Name
            <span class="text-[#C72615]">*</span></label>
        <input type="text"
               maxlength = "75"
               name="{{$methodData->gateway_key}}_card_first_name"
               value="{{old("{$methodData->gateway_key}_card_first_name")}}"
               class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
               required placeholder="First Name" />
        <span class="text-red-600 text-xs error_input">
            @error ("{$methodData->gateway_key}_card_first_name")
            {{ $message }}
            @enderror
        </span>
    </div>
    <div class="mb-[15px]">
        <label for="{{$methodData->gateway_key}}_card_last_name" class="text-[#333] text-xs font-bold">Last Name
            <span class="text-[#C72615]">*</span></label>
        <input type="text"
               maxlength = "75"
               name="{{$methodData->gateway_key}}_card_last_name"
               value="{{old("{$methodData->gateway_key}_card_last_name")}}"
               class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
               required placeholder="Last Name" />
        <span class="text-red-600 text-xs error_input">
            @error ("{$methodData->gateway_key}_card_last_name")
            {{ $message }}
            @enderror
        </span>
    </div>
    <div class="mb-[15px]">
        <label for="{{$methodData->gateway_key}}_country" class="text-[#333] text-xs font-bold">Country <span
                class="text-[#C72615]">*</span></label>
        <select
            class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5  bg-no-repeat bg-[calc(100%-10px)_center]"
            name="{{$methodData->gateway_key}}_country">
            <option value="">Please select</option>
            {!! $comboCountry !!}
        </select>
        <span class="text-red-600 text-xs error_input">
            @error ("{$methodData->gateway_key}_country")
            {{ $message }}
            @enderror
        </span>
    </div>
    <div class="lg:flex lg:justify-between">
        <div class="mb-[15px] lg:w-[310px]">
            <label for="{{$methodData->gateway_key}}_address" class="text-[#333] text-xs font-bold">Address
                <span class="text-[#C72615]">*</span></label>
            <input type="text"
                   autocomplete="one-time-code"
                   name="{{$methodData->gateway_key}}_address"
                   value="{{old("{$methodData->gateway_key}_address")}}"
                   class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                   required placeholder="Address" />
            <span class="text-red-600 text-xs error_input">
                @error ("{$methodData->gateway_key}_address")
                {{ $message }}
                @enderror
            </span>
        </div>

        <div class="mb-[15px] lg:w-[310px]">
            <label class="text-[#333] text-xs font-bold">City/County
                <span class="text-[#C72615]">*</span></label>
            <input type="text"
                   autocomplete="one-time-code"
                   name="{{$methodData->gateway_key}}_city"
                   value="{{old("{$methodData->gateway_key}_city")}}"
                   class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                   required placeholder="City/County" />
            <span class="text-red-600 text-xs error_input">
                @error ("{$methodData->gateway_key}_city")
                {{ $message }}
                @enderror
            </span>
        </div>
    </div>
    <div class="lg:flex lg:justify-between">
        <div class="mb-[15px] lg:mb-0 lg:w-[310px]">
            <label for="card-number" class="text-[#333] text-xs font-bold title_state">State/Province/Region
                <span class="text-[#C72615]">*</span></label>
            <input type="text"
                   autocomplete="one-time-code"
                   id="{{$methodData->gateway_key}}_state_input"
                   name="{{$methodData->gateway_key}}_state"
                   value="{{old("{$methodData->gateway_key}_state")}}"
                   class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                   required placeholder="State/Province/Region" />
            <select
                disabled
                style="display: none"
                id="{{$methodData->gateway_key}}_state_slb"
                class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5  bg-no-repeat bg-[calc(100%-10px)_center]"
                name="{{$methodData->gateway_key}}_state">
            </select>
            <span class="text-red-600 text-xs error_input">
                @error ("{$methodData->gateway_key}_state")
                {{ $message }}
                @enderror
            </span>
        </div>
        <div class="lg:w-[310px]">
            <label for="{{$methodData->gateway_key}}_zipcode" class="text-[#333] text-xs font-bold">ZIP/Postal code
                <span class="text-[#C72615]">*</span></label>
            <input type="text"
                   autocomplete="one-time-code"
                   oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                   maxlength = "15"
                   name="{{$methodData->gateway_key}}_zipcode"
                   value="{{old("{$methodData->gateway_key}_zipcode")}}"
                   class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                   required placeholder="ZIP/Postal code" />
            <span class="text-red-600 text-xs error_input">
                @error ("{$methodData->gateway_key}_zipcode")
                {{ $message }}
                @enderror
            </span>
        </div>
    </div>
</div>
