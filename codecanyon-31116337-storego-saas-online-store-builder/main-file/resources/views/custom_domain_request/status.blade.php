@props(['custom_domain_request'])

@if ($custom_domain_request->status == 0)
    <x-badge variant="destructive">
        {{ __(\App\Models\CustomDomainRequest::$statues[$custom_domain_request->status]) }}
    </x-badge>
@elseif($custom_domain_request->status == 1)
    <x-badge>
        {{ __(\App\Models\CustomDomainRequest::$statues[$custom_domain_request->status]) }}
    </x-badge>
@elseif($custom_domain_request->status == 2)
    <x-badge variant="secondary">
        {{ __(\App\Models\CustomDomainRequest::$statues[$custom_domain_request->status]) }}
    </x-badge>
@endif