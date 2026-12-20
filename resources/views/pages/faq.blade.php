<x-layout title="FAQ" description="Answers to common questions about booking a Tanzania safari: visas, payments, safety and the Great Migration." :schema="$schema" page="faq">
  <x-page-head kicker="FAQ" title="Good questions." />
  <section class="section">
    <div class="wrap">
      <div class="faq">
        @foreach ($faqs as $f)
          <details>
            <summary>{{ t($f['q']) }}</summary>
            <p>{{ t($f['a']) }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>
</x-layout>
