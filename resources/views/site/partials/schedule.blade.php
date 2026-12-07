{{-- Cohort schedule (home and courses pages). The cards are filled by UI.schedule() in app.js from window.SD.schedule. --}}
<section class="band soft skd" id="schedule">
 <div class="wrap">
  <div class="skd-head">
   <div><span class="chip" id="skdUpd"></span><h2>{{ setting('schedule.title') }}</h2><p>{{ setting('schedule.intro') }}</p></div>
   <div class="skd-now"><b><i></i> شغالة دلوقتي</b><ul id="skdRun"></ul></div>
  </div>
  <div class="skd-list" id="sched"></div>
  <div class="skd-soon" id="skdSoon"></div>
  <div class="skd-rec">
   <div class="skd-rec-h"><span class="skd-off" dir="ltr">-{{ setting('schedule.recorded_discount', 20) }}%</span><div><h3>{{ setting('schedule.recorded_title') }}</h3><p>{{ setting('schedule.recorded_text') }}</p></div></div>
   <div class="skd-rec-g" id="skdRec"></div>
  </div>
  <div class="skd-cta"><div><b>{{ setting('schedule.cta_title') }}</b><p>{{ setting('schedule.cta_text') }}</p></div><a class="btn btn-ghost" id="skdForm" target="_blank" rel="noopener">سجل بياناتك</a><a class="btn btn-red" id="skdWa" target="_blank" rel="noopener">احجز على واتساب</a></div>
 </div>
</section>
