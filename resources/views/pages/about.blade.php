@extends('layouts.app')

@section('title', __('site.about.title') . ' | Fashion & F&B Festival 2027')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
    <header class="mx-auto mb-12 max-w-4xl text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-primary">FASHION &amp; F&amp;B FESTIVAL · JAKARTA 2027</p>
        <h1 class="mt-4 text-4xl font-black text-gray-900 md:text-5xl">{{ __('site.about.title') }}</h1>
        <p class="mx-auto mt-5 max-w-3xl text-lg leading-8 text-gray-700">{{ __('site.about.mission') }}</p>
    </header>

    <section class="grid gap-6 lg:grid-cols-[1.4fr_0.8fr]">
        <div class="rounded-3xl border border-gray-200 bg-white p-8 shadow-sm md:p-10">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">{{ __('site.about.background_title') }}</p>
            <p class="mt-4 text-xl leading-8 text-gray-800">{{ __('site.about.executive_summary') }}</p>
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <article class="rounded-2xl bg-orange-50 p-5 ring-1 ring-orange-100">
                    <h2 class="font-bold text-gray-900">{{ __('site.about.carbon_title') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-gray-700">{{ __('site.about.carbon_body') }}</p>
                </article>
                <article class="rounded-2xl bg-violet-50 p-5 ring-1 ring-violet-100">
                    <h2 class="font-bold text-gray-900">{{ __('site.about.waste_title') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-gray-700">{{ __('site.about.waste_body') }}</p>
                </article>
                <article class="rounded-2xl bg-amber-50 p-5 ring-1 ring-amber-100 sm:col-span-2">
                    <h2 class="font-bold text-gray-900">{{ __('site.about.collaboration_title') }}</h2>
                    <p class="mt-2 text-sm leading-6 text-gray-700">{{ __('site.about.collaboration_body') }}</p>
                </article>
            </div>
        </div>

        <aside class="rounded-3xl bg-primary p-8 text-white shadow-sm">
            <h2 class="text-2xl font-bold">{{ __('site.about.organization_title') }}</h2>
            <p class="mt-4 leading-7 text-white/85">{{ __('site.about.history') }}</p>
            <div class="mt-8 border-t border-white/20 pt-6">
                <h3 class="font-semibold">{{ __('site.about.strategic_partners') }}</h3>
                <ul class="mt-4 flex flex-wrap gap-2">
                    @foreach(__('site.about.partners') as $partner)
                        <li class="rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-sm">{{ $partner }}</li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </section>

    <section class="mt-12">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900">{{ __('site.about.experiences_title') }}</h2>
            <p class="mt-2 text-gray-600">{{ __('site.about.experiences_note') }}</p>
        </div>
        <div class="overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-left text-sm text-gray-700">
                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-600">
                    <tr>
                        <th class="px-5 py-4 font-semibold">{{ __('site.about.experience_number') }}</th>
                        <th class="px-5 py-4 font-semibold">{{ __('site.about.experience_name') }}</th>
                        <th class="px-5 py-4 font-semibold">{{ __('site.about.experience_highlight') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach(__('site.about.experiences') as $experience)
                        <tr class="hover:bg-orange-50/50">
                            <td class="px-5 py-4 font-semibold text-primary">{{ $experience['no'] }}</td>
                            <td class="px-5 py-4 font-semibold text-gray-900">{{ $experience['code'] }}</td>
                            <td class="px-5 py-4">{{ $experience['theme'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-12">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">{{ __('site.about.programs_title') }}</h2>
            </div>
            <a href="{{ route('sponsors.index') }}" class="font-semibold text-primary hover:underline">{{ __('site.about.programs_cta') }}</a>
        </div>
        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach(__('site.about.programs') as $program)
                <article class="flex h-full flex-col rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900">{{ $program['title'] }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-6 text-gray-700">{{ $program['body'] }}</p>
                    @if (! empty($program['route']))
                        <a href="{{ route($program['route']) }}" class="mt-5 font-semibold text-primary hover:underline">{{ $program['link'] }}</a>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-12 rounded-3xl border border-gray-200 bg-white p-8 shadow-sm">
        <h2 class="text-3xl font-bold text-gray-900">{{ __('site.about.strength_title') }}</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach(__('site.about.stats') as $stat)
                <article class="rounded-2xl bg-gray-50 p-6 text-center">
                    <p class="text-4xl font-black text-primary">{{ $stat['value'] }}</p>
                    <p class="mt-2 font-semibold text-gray-800">{{ $stat['label'] }}</p>
                    <p class="mt-1 text-xs uppercase tracking-wide text-gray-500">{{ $stat['source'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-12 grid gap-5 sm:grid-cols-2">
        <article class="rounded-2xl border border-gray-200 bg-white p-6">
            <h2 class="font-bold text-gray-900">{{ __('site.about.contact_congress') }}</h2>
            <p class="mt-2 text-gray-600">{{ __('site.about.contact_address') }}</p>
        </article>
        <article class="rounded-2xl border border-gray-200 bg-white p-6">
            <h2 class="font-bold text-gray-900">{{ __('site.about.contact_expo') }}</h2>
            <p class="mt-2 text-gray-600">{{ __('site.about.contact_partner') }}</p>
        </article>
    </section>
</div>
@endsection
