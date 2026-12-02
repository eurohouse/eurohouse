<style>
:root {
    --backsize: <?=$session['back_size'];?>pt;
    --foresize: <?=$session['fore_size'];?>pt;
    --inputsize: <?=$session['input_size'];?>pt;
    --head1size: <?=$session['head1_size'];?>pt;
    --head2size: <?=$session['head2_size'];?>pt;
    --head3size: <?=$session['head3_size'];?>pt;
    --dispsize: <?=$session['disp_size'];?>pt;
    --priv1size: <?=$session['priv1_size'];?>pt;
    --priv2size: <?=$session['priv2_size'];?>pt;
    --priv3size: <?=$session['priv3_size'];?>pt;
    --backcolor: <?=$session['back_color'];?>;
    --forecolor: <?=$session['fore_color'];?>;
    --inputcolor: <?=$session['input_color'];?>;
    --backtextcolor: <?=$session['back_text_color'];?>;
    --foretextcolor: <?=$session['fore_text_color'];?>;
    --inputtextcolor: <?=$session['input_text_color'];?>;
    --blankcolor: <?=$session['blank_color'];?>;
    --blanktextcolor: <?=$session['blank_text_color'];?>;
    --arcforecolor: <?=$session['arc_fore_color'];?>;
    --arcinputcolor: <?=$session['arc_input_color'];?>;
    --background: url("<?=$background;?>");
    --bicolor: <?=alphaChannel($session['back_color'],$session['opacity']);?>;
    --qucolor: <?=alphaChannel($session['back_color'],'IF');?>;
    --marquee-animation: scrollMarquee <?=$session['marquee'].'s';?> linear infinite;
    --grad-line: <?=$session['gradient_fore'].'deg';?>;
    --grad-button: <?=$session['gradient_button'].'deg';?>;
    --border-radius: <?=$session['border_radius'];?>;
    --text-border-radius: <?=$session['text_border_radius'];?>;
    --box-shadow: <?=$session['box_shadow'];?>;
    --text-box-shadow: <?=$session['text_box_shadow'];?>;
    --text-shadow: <?=$session['text_shadow'];?>;
    --position: <?=$session['position'];?>;
    --gradient-fore: linear-gradient(var(--grad-line), var(--forecolor) 0%, var(--arcforecolor) 100%);
    --gradient-input: linear-gradient(var(--grad-line), var(--inputcolor) 0%, var(--arcinputcolor) 100%);
    --gradient-power: linear-gradient(var(--grad-button), var(--forecolor) 0%, var(--arcforecolor) 100%);
    --blur-filter: blur(<?=$session['blur'];?>px) brightness(<?=$session['brightness'];?>%) saturate(<?=$session['saturation'];?>%) contrast(<?=$session['contrast'];?>%) sepia(<?=$session['sepia'];?>%) grayscale(<?=$session['grayscale'];?>%) hue-rotate(<?=$session['hue'];?>deg);
    --filter: none; --backdrop-filter: none; --backdrop-opacity: none;
    --overlay-before-bg: none; --overlay-before-ani: none;
    --overlay-after-bg: none; --overlay-after-ani: none;
    --image-opacity: <?=$session['image_opacity'];?>;
    --image-opacity-hover: <?=$session['image_opacity_hover'];?>;
    --thumb-opacity: <?=$session['thumb_opacity'];?>;
    --thumb-opacity-hover: <?=$session['thumb_opacity_hover'];?>;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_ascii'];?>");
    unicode-range: U+0000-007F;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_latin'];?>");
    unicode-range: U+0080-00FF;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_phone'];?>");
    unicode-range: U+0100-036F;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_greek'];?>");
    unicode-range: U+0386-03CE;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_cyril'];?>");
    unicode-range: U+0400-045F;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_arabi'];?>");
    unicode-range: U+0600-077F;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_korea'];?>");
    unicode-range: U+1100-11FF, U+3100-318F, U+A000-D7A3;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_japan'];?>");
    unicode-range: U+2E80-30FF, U+3190-4DFF, U+D7A4-FB1C;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_other'];?>");
    unicode-range: U+0370-0385, U+03CF-03FF, U+0460-05FF, U+0590-05FF, U+0780-10FF, U+1200-25FF, U+2700-2E7F, U+4E00-9FFF, U+FB1D-1F2FF, U+1F650-1F67F, U+1F700-10FFFF;
}
@font-face {
    font-family: "euro"; src: url("<?=$session['font_emoji'];?>");
    unicode-range: U+2600-26FF, U+1F300-1F64F, U+1F680-1F6FF;
}
@font-face { font-family: "userDefine"; src: url("<?=$request['input'];?>"); }
body {
    -moz-filter: var(--filter); filter: var(--filter);
    -moz-backdrop-filter: var(--blur-filter);
    backdrop-filter: var(--blur-filter);
    background-image: var(--background); background-size: cover;
    background-repeat: no-repeat; background-position: var(--position);
    background-color: var(--backcolor); color: var(--backtextcolor);
    font-family: "euro"; font-size: var(--backsize); overflow: hidden;
    text-shadow: var(--text-shadow);
}

.clock-holder {
    position: relative;      /* держатель, как у остальных полей */
    display: inline-block;   /* стоит в строке с полями и кнопками */
    vertical-align: middle;
    height: 22vh;            /* размер держателя — меняйте на нужный */
    width: 22vh;
    margin: 4px;
    box-sizing: border-box;
}

#clockCanvas {
    display: block;          /* обычный блочный элемент внутри дива, не absolute */
    width: 100%;
    height: 100%;
}

.topBarItem {
    border: none; border-radius: 0px; position: relative;
    background-color: var(--bicolor); color: var(--backtextcolor);
    width: 100%; height: 40px; left: 0%; top: 0px;
}
.topbar {
    border: none; border-radius: 0px; position: relative;
    background-color: var(--bicolor); color: var(--backtextcolor);
    width: 100%; height: 220px; left: 0%; top: -2px;
    display: flex; flex-direction: column; flex-wrap: nowrap;
    <?php if ((($session['observe']!=0)&&($session['spectate']!=0))||(($session['observe']!=0)&&($session['spectate']==0))) { ?>display: none;<?php } ?>
}
.upperGap {
    border: none; border-radius: 0px; position: relative;
    background-color: var(--bicolor); color: var(--backtextcolor);
    width: 100%; height: 1.2em; left: 0%; top: -2px;
    text-align: center; overflow: hidden;
    <?php if ((($session['observe']!=0)&&($session['spectate']!=0))||(($session['observe']!=0)&&($session['spectate']==0))||(($session['observe']==0)&&($session['spectate']!=0))||(($session['observe']==0)&&($session['spectate']==0)&&(!isAuthorized()))) { ?>display: none;<?php } ?>
}
.lowerGap {
    border: none; border-radius: 0px; position: relative;
    background-color: var(--bicolor); color: var(--backtextcolor);
    width: 100%; height: 1.6em; left: 0%; top: -5px;
    text-align: center; overflow: hidden;
    <?php if ((($session['observe']!=0)&&($session['spectate']!=0))||(($session['observe']!=0)&&($session['spectate']==0))||(($session['observe']==0)&&($session['spectate']!=0))||(($session['observe']==0)&&($session['spectate']==0)&&($isModeNull!=0))) { ?>display: none;<?php } ?>
}
.grid-container {
    display: grid; grid-template-columns: repeat(8,1fr);
    grid-auto-rows: min-content;
    align-items: start; position: relative;
}
.grid-item {
    display: flex; flex-direction: column;
    align-items: center; position: relative;
    justify-content: flex-start; text-align: center;
    width: auto; height: 100%;
}
.grid-icon {
    position: relative; max-width: 100%; max-height: 100%;
    width: auto; height: auto; object-fit: contain;
}
.grid-label { margin: 0; padding: 0; position: relative; }
@media (max-width: 1880px) {
    .grid-container { grid-template-columns: repeat(7,1fr); }
}
@media (max-width: 1640px) {
    .grid-container { grid-template-columns: repeat(6,1fr); }
}
@media (max-width: 1440px) {
    .grid-container { grid-template-columns: repeat(5,1fr); }
}
@media (max-width: 1280px) {
    .grid-container { grid-template-columns: repeat(4,1fr); }
}
@media (max-width: 1024px) {
    .grid-container { grid-template-columns: repeat(3,1fr); }
}
@media (max-width: 768px) {
    .grid-container { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 480px) {
    .grid-container { grid-template-columns: 1fr; }
}
@keyframes scrollMarquee {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-100%); }
}
.urgent { overflow: hidden; cursor: pointer; display: inline-block; }
.marquee {
    overflow: hidden; white-space: nowrap; cursor: pointer;
    display: inline-block; animation: var(--marquee-animation);
}
.panel {
    border: none; border-radius: 0px; position: relative;
    background-color: var(--bicolor); color: var(--backtextcolor);
    overflow-y: scroll; width: 100%; height: <?=(isAuthorized())?50:54;?>%;
    left: 0%; top: -2px; <?php if ((($session['observe']!=0)&&($session['spectate']!=0))||(($session['observe']!=0)&&($session['spectate']==0))||(($session['observe']==0)&&($session['spectate']!=0))) { ?>display: none;<?php } ?>
}
.customPanel {
    border: none; border-radius: 0px; position: relative;
    background-color: var(--bicolor); color: var(--backtextcolor);
    <?php if ((($session['observe']!=0)&&($session['spectate']!=0))||(($session['observe']!=0)&&($session['spectate']==0))||(($session['observe']==0)&&($session['spectate']!=0))) { ?>display: none;<?php } ?>
}
.bivalviaLeft { float: left; overflow-y: scroll; width: 20%; flex: 0%; }
.bivalviaRight { float: right; width: 80%; flex: 0%; }
.bivalviaRow { display: flex; height: 50%; }
.bivalviaRow:after { content: ""; display: table; clear: both; }
.overlay {
    width: 100%; height: 100%; filter: var(--backdrop-filter);
    border: none; border-radius: 0px;
    background-color: var(--bicolor); color: var(--backtextcolor);
}
.overlay:before {
    content: ''; position: absolute; opacity: var(--backdrop-opacity);
    width: 100%; height: 100%; z-index: -1000; top: 0; left: 0;
    background: var(--overlay-before-bg);
    animation: var(--overlay-before-ani);
}
.overlay:after {
    content: ''; position: absolute; opacity: var(--backdrop-opacity);
    width: 100%; height: 100%; z-index: -1000; top: 0; left: 0;
    background: var(--overlay-after-bg);
    animation: var(--overlay-after-ani);
}
@keyframes vlines {
    0%, 100% { transform: translateX(0%); opacity: 0.5; }
    10% { transform: translateX(-1%); }
    20% { transform: translateX(1%); }
    30% { transform: translateX(-2%); opacity: 0.75; }
    40% { transform: translateX(3%); }
    50% { transform: translateX(-3%); opacity: 0.5; }
    60% { transform: translateX(8%); }
    70% { transform: translateX(-3%); opacity: 0.5; }
    80% { transform: translateX(10%); opacity: 0.25; }
    90% { transform: translateX(-2%); }
}
@keyframes grains {
    0%, 100% { transform: translate(0%, 0%); }
    10% { transform: translate(-1%, -1%); }
    20% { transform: translate(1%, 1%); }
    30% { transform: translate(-2%, -2%); }
    40% { transform: translate(3%, 3%); }
    50% { transform: translate(-3%, -3%); }
    60% { transform: translate(4%, 4%); }
    70% { transform: translate(-4%, -4%); }
    80% { transform: translate(2%, 2%); }
    90% { transform: translate(-3%, -3%); }
}
a, p, b, i, span, label {
    color: var(--backtextcolor);
    font-family: "euro"; font-size: var(--backsize);
    text-shadow: var(--text-shadow);
}
table, tr, td, th {
    color: var(--backtextcolor);
    font-family: "euro"; font-weight: normal;
    font-size: var(--backsize); text-align: center;
    border-collapse: separate; border-spacing: 0;
    text-shadow: var(--text-shadow);
}
.wrapper {
    color: var(--backtextcolor);
    font-family: "euro"; font-weight: normal;
    font-size: var(--backsize); text-align: center;
    border-collapse: separate; border-spacing: 0;
    text-shadow: var(--text-shadow); white-space: normal;
    word-wrap: break-word; overflow-wrap: break-word;
    word-break: break-all;
}
table thead {
    color: var(--backtextcolor);
    font-family: "euro"; font-weight: normal;
    font-size: var(--backsize); text-align: center;
    position: sticky; z-index: 1; inset-block-start: 0;
    text-shadow: var(--text-shadow);
}
table tfoot {
    color: var(--backtextcolor);
    font-family: "euro"; font-weight: normal;
    font-size: var(--backsize); text-align: center;
    position: sticky; z-index: 1; inset-block-end: 0;
    text-shadow: var(--text-shadow);
}
.progress {
    width: 100%; height: 1.4em; border: none;
    position: relative; background: var(--inputcolor);
    border-radius: var(--text-border-radius);
    box-shadow: var(--text-box-shadow);
}
.progressBar {
    height: 1.4em; border-radius: var(--text-border-radius);
    background: var(--gradient-fore);
    transition: width 0.5s ease; position: relative;
    box-shadow: var(--box-shadow);
}
.progressBar::before {
    background: var(--gradient-fore);
    animation: progress-bar-animate 1.5s linear infinite;
}
@keyframes progress-bar-animate {
    0% { background-position: -100% 0; }
    100% { background-position: 100% 0; }
}
img { position: relative; opacity: var(--image-opacity); }
img:hover { position: relative; opacity: var(--image-opacity-hover); }
.thumb { position: relative; opacity: var(--thumb-opacity); }
.thumb:hover { position: relative; opacity: var(--thumb-opacity-hover); }
input[type=text], input[type=password], input[type=number], select, textarea {
    background: var(--gradient-input); background-size: 100%;
    color: var(--inputtextcolor); border: none;
    border-radius: var(--text-border-radius);
    font-family: "euro"; position: relative;
    font-size: var(--inputsize);
    height: 1.4em; display: inline-block;
    vertical-align: baseline;
    box-shadow: var(--text-box-shadow);
}
select option {
    -webkit-appearance: none; -moz-appearance: none;
    -ms-appearance: none; appearance: none;
    background-color: var(--inputcolor);
    color: var(--inputtextcolor);
}
select option:checked, select option:hover {
    background-color: var(--forecolor);
    color: var(--foretextcolor);
}
select:focus > option:checked {
    background-color: var(--forecolor);
    color: var(--foretextcolor);
}
select:checked > option:focus {
    background-color: var(--forecolor);
    color: var(--foretextcolor);
}
input[type=button], input[type=image], button {
    background: var(--gradient-fore); background-size: 100%;
    color: var(--foretextcolor); border: none;
    border-radius: var(--border-radius);
    font-family: "euro"; position: relative;
    font-size: var(--foresize);
    height: 1.4em; display: inline-block;
    vertical-align: baseline; box-shadow: var(--box-shadow);
}
#powerButton {
    <?php if ((($session['observe']==0)&&($session['spectate']!=0))||(($session['observe']==0)&&($session['spectate']==0))) { ?>display: none;<?php } ?>
}
input.power {
    background: var(--gradient-power); top: 7px; width: 1.4em;
}
input.calcButton {
    background: var(--gradient-power); height: 1.4em; width: 1.4em;
}
input[type=checkbox] {
    background: var(--gradient-input); background-size: 100%;
    border: none; border-radius: var(--border-radius);
    position: relative;
    width: 1.4em; height: 1.4em; display: inline-block;
    vertical-align: baseline; box-shadow: var(--text-box-shadow);
}
.custom-checkbox-input {
    position: absolute; opacity: 0;
    cursor: pointer; height: 0; width: 0;
}
.custom-checkbox-box {
    display: inline-flex; align-items: center;
    justify-content: center; width: 1.4em; height: 1.4em;
    border-radius: var(--border-radius);
    background: var(--gradient-input);
    box-shadow: var(--text-box-shadow);
    flex-shrink: 0; vertical-align: middle;
    margin-right: 0.5em; position: relative;
    transition: all 0.2s ease;
}
.custom-checkbox-input:checked + .custom-checkbox-box::after {
    content: '✔'; color: var(--foretextcolor);
    font-size: 0.9em; line-height: 1;
    display: block; text-align: center;
}
.custom-checkbox-wrapper:hover .custom-checkbox-box {
    filter: brightness(1.1);
}
.custom-checkbox-input:focus + .custom-checkbox-box {
    outline: 2px solid var(--forecolor);
    outline-offset: 2px;
}
.custom-checkbox-label {
  color: var(--backtextcolor); font-family: "euro";
  font-size: var(--inputsize); vertical-align: middle;
  user-select: none; cursor: pointer;
}
input[type=range] {
    appearance: none; position: relative;
    width: 90%; height: 26px; border: none; outline: none;
    border-radius: var(--border-radius); background: var(--gradient-input);
    background-size: 100%; box-shadow: var(--box-shadow);
}
input[type=range]::-webkit-slider-thumb {
    -webkit-appearance: none; appearance: none;
    position: relative; border: none;
    width: 26px; height: 26px;
    border-radius: var(--border-radius); 
    background: var(--gradient-fore); cursor: pointer;
    background-size: 100%; box-shadow: var(--box-shadow);
}
input[type=range]::-moz-range-thumb {
    -moz-appearance: none; appearance: none;
    position: relative; border: none;
    width: 26px; height: 26px;
    border-radius: var(--border-radius); 
    background: var(--gradient-fore); cursor: pointer;
    background-size: 100%; box-shadow: var(--box-shadow);
}
h1 {
    color: var(--backtextcolor); font-family: "euro";
    font-size: var(--head1size); font-weight: normal;
    text-shadow: var(--text-shadow);
}
h2 {
    color: var(--backtextcolor); font-family: "euro";
    font-size: var(--head2size); font-weight: normal;
    text-shadow: var(--text-shadow);
}
h3 {
    color: var(--backtextcolor); font-family: "euro";
    font-size: var(--head3size); font-weight: normal;
    text-shadow: var(--text-shadow);
}
.block {
    color: var(--backtextcolor); font-family: "euro";
    font-size: 0.2em; top: 3px;
}
.userDefine {
    color: var(--backtextcolor); font-family: "userDefine";
    font-size: var(--dispsize);
}
</style>


