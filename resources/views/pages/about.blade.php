<x-layout title="About us" description="Serengeti Guides Safari is a Tanzanian-owned safari company run by professional guides, based in Arusha." page="about">
  <x-page-head kicker="About us" title="A safari company <em>run by guides.</em>" />
  <section class="section">
    <div class="wrap split">
      <x-photo :alt="t('Founder with the first safari vehicle')" tone="dusk" ratio="4/5" />
      <div class="story">
        {{-- TODO: hadithi halisi ya kampuni --}}
        <p class="lede">{{ t('We started with one Land Cruiser and a simple idea: the person who plans your safari should be the person who guides it.') }}</p>
        <p>{{ t('Write the real founding story here — where the founder grew up, how long they guided for other companies, the first guests, and why the company exists.') }}</p>
        <h3>{{ t('What we believe') }}</h3>
        <ul>
          <li><strong>{{ t('Private, always.') }}</strong> {{ t('Your vehicle, your pace.') }}</li>
          <li><strong>{{ t('Honest expectations.') }}</strong> {{ t("We'll tell you if a month isn't right for what you want to see.") }}</li>
          <li><strong>{{ t('Local, fully.') }}</strong> {{ t('Tanzanian-owned, Tanzanian-guided, fair wages for every team member.') }}</li>
          <li><strong>{{ t('Leave it better.') }}</strong> {{ t('A share of every safari supports community and conservation projects.') }}</li>
        </ul>
        <p class="lic">{{ $site['license'] }} {{ t('· Member of TATO (TODO)') }}</p>
      </div>
    </div>
  </section>
</x-layout>
