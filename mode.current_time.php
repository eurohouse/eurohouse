<!-- time -->
<!-- AD: Calendario y cronógrafo; AG: Calendario y cronógrafo; AR: Calendario y cronógrafo; AT: Kalender und Chronograph; BE: Calendrier et chronographe; BR: Calendário e cronógrafo; CH: Chronographia; CL: Calendario y cronógrafo; CN: 日期和时间; CO: Calendario y cronógrafo; CU: Calendario y cronógrafo; CY: Χρονογραφία; DD: Kalender und Chronograph; DE: Kalender und Chronograph; DR: Kalender und Chronograph; ES: Calendario y cronógrafo; FR: Calendrier et chronographe; GR: Χρονογραφία; HE: Kalender und Chronograph; IN: कालक्रम; IT: Calendario e cronografo; JP: 日時; KP: 날짜 및 시간; KR: 날짜 및 시간; LK: कालक्रम; MC: Calendrier et chronographe; MD: Calendar și cronograf; MX: Calendario y cronógrafo; NP: ལོ་ཐོ་དང་དུས་ཚོད།; PT: Calendário e cronógrafo; RO: Calendar și cronograf; RS: Календар и хронограф; RU: Дата и время; SM: Calendario e cronografo; SP: Chronographia; TR: Takvim ve Kronograf; UA: Календар і хронограф; VA: Chronographia -->
<div class="customPanel" style="width:100%;">
    <canvas id="clockCanvas" style="display:block;position:absolute;inset:0;width:100%;height:100%;"></canvas>
	<label class="custom-checkbox-wrapper">
    <input type="checkbox" id="enableTickerTumblr" class="custom-checkbox-input" value="<?=$session['ticker'];?>" <?=($session['ticker']!=0)?'checked':'';?> onchange="setdata('ticker',flip(profileTicker.value));">
    <span class="custom-checkbox-box"></span>
    <span class="custom-checkbox-label"><?=term('Clock Ticker',$settings,$session);?></span>
</div>
<div class='customPanel' style="width:100%;height:240px;">
    <div class="clock-holder" style="height:calc(100% - 20px);aspect-ratio:1/1;margin:10px auto;position:relative;"></div>
</div>