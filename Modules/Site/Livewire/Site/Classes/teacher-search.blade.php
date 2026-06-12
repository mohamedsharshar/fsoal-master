<div class="cta-search-section">
    <div class="container">
        <div class="text-center mb-4">
            <h5>@lang('ms_lang.classes_search_header')</h5>
            <div class="po-search">
                <input type="search" class="form-control w-100 mx-auto" placeholder="@lang('ms_lang.search_for_class')"  wire:model.live="$parent.search"/>
                <button><i class="fal fa-search"></i></button>
            </div>
        </div>
    </div>
</div>
