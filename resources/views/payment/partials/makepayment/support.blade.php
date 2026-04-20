
    <div class="bg-white rounded-md border border-[#ddd] shadow-[0_3px_7px_0_rgba(0,0,0,0.10)] py-5 px-[18px]">
        <h3 class="flex justify-center items-center gap-[10px] text-lg text-[#0082DC] font-bold"
            style="
                <?php if(isset($configData['color_code']['need_help_title_text_color'])): ?> color: <?php echo e($configData['color_code']['need_help_title_text_color']); ?> !important; <?php endif; ?>
                ">
            <img style="
            <?php echo isset($configData['color_code']['need_help_title_text_color']) ? 'background:'.$configData['color_code']['need_help_title_text_color'] : 'background:#0082dc'?>
            " src="https://d3e5x5g6n8is1m.cloudfront.net/uploads/icon-lamp-1716448613.svg" alt="NEED HELP 24/7" title="NEED HELP 24/7">
            NEED HELP 24/7
        </h3>
        <div class="mt-5">
            <div class="flex items-center gap-[6px]">
                <img src="https://d3e5x5g6n8is1m.cloudfront.net/uploads/mail-icon-1700537956.svg" alt="Email" title="Email">
                <a href="{{$urlLocalSite['urlHome']}}/contact-us" class="text-[#B53338]" title="{{$configData['support_content']['email']}}"
                   style="font-size: 15px;
                   @if(isset($configData['color_code']['email_text_color'])) color: {{$configData['color_code']['email_text_color']}} !important; @endif
                       ">
                    {{$configData['support_content']['email']}}
                </a>
            </div>
            <div class="h-[1px] w-full bg-[#DDD] mt-4"></div>
            <ul>
                @foreach($configData['support_content']['contact']['need_help'] as $contact)
                    <li class="flex items-center gap-[6px] text-[#333] text-sm mt-4">
                        <img width="22" src="{{$contact['contact_image']}}" alt="{{$contact['contact_name']}}" title="{{$contact['contact_name']}}">
                        <span class="flex-1">{{$contact['contact_name']}}</span>
                        <span class="text-[#4D4D4D]"><a href="{{$contact['contact_href']}}" target="_blank">{{$contact['contact_value']}}</a></span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>


<script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
<script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>
