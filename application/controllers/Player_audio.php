<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Player_audio extends CI_Controller {

    public function index()
    {
        $base = base_url();
        $this->output
            ->set_content_type('text/html')
            ->set_output('<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>AP</title>
<script>var BASE='.$base.';</script>
</head>
<body style="margin:0;overflow:hidden;background:transparent">
<audio id="pf" preload="auto" style="width:0;height:0"></audio>
<script>
(function(){
var a=document.getElementById("pf"),i=0,q=[],l=0,V=.8;
function s(){try{localStorage.setItem("lq",JSON.stringify(q));localStorage.setItem("li",i);localStorage.setItem("ll",l);localStorage.setItem("lv",V);if(a.duration)localStorage.setItem("pt",a.currentTime);localStorage.setItem("pp",a.paused?"0":"1")}catch(e){}}
window.addEventListener("message",function(e){
var d=e.data||{};
if(d.type==="play"){
var x=new XMLHttpRequest();
x.open("GET",BASE+"player/info/"+d.song.id,true);
x.onload=function(){if(x.status===200){var r=JSON.parse(x.responseText);q=[{id:r.id,title:r.title,artist:r.artist,file_path:r.file_path,cover_path:r.cover_path}];i=0;a.src=BASE+"player/stream/"+r.id;a.load();a.play();s();}};
x.send();
}else if(d.type==="resume"){
try{var sq=localStorage.getItem("lq");if(sq){q=JSON.parse(sq);i=parseInt(localStorage.getItem("li"))||0;l=parseInt(localStorage.getItem("ll"))||0;V=parseFloat(localStorage.getItem("lv"))||.8;a.volume=V;var pt=parseFloat(localStorage.getItem("pt"))||0;var pp=localStorage.getItem("pp");if(q[i]){a.src=BASE+"player/stream/"+q[i].id;a.load();if(pp==="0"||pp===null){a.currentTime=pt;a.play();}}}parent.postMessage({type:"ready"},"*");}catch(e){parent.postMessage({type:"ready"},"*");}
}else if(d.type==="toggle"){a.paused?a.play():a.pause();s();}
else if(d.type==="seek"){if(d.time!==null&&d.time!==undefined&&a.duration)a.currentTime=d.time;}
else if(d.type==="next"){if(i<q.length-1){i++;a.src=BASE+"player/stream/"+q[i].id;a.load();a.play();s();}}
else if(d.type==="prev"){if(a.currentTime>3){a.currentTime=0;return;}if(i>0){i--;a.src=BASE+"player/stream/"+q[i].id;a.load();a.play();s();}}
else if(d.type==="volume"){a.volume=d.vol;V=d.vol;s();}
else if(d.type==="loop"){l=d.mode;s();}
else if(d.type==="stop"){a.pause();a.src="";s();}
else if(d.type==="addq"){var ok=!q.some(function(s){return s.id===d.song.id;});if(ok){q.push(d.song);i=0;if(q.length===1){a.src=BASE+"player/stream/"+q[i].id;a.load();a.play();}s();}}
});
a.addEventListener("timeupdate",function(){if(a.duration&&isFinite(a.duration)){parent.postMessage({type:"time",ct:a.currentTime,du:a.duration,pct:(a.currentTime/a.duration)*100},"*");}});
a.addEventListener("loadedmetadata",function(){parent.postMessage({type:"meta",du:a.duration},"*");});
a.addEventListener("play",function(){parent.postMessage({type:"state",playing:true},"*");});
a.addEventListener("pause",function(){parent.postMessage({type:"state",playing:false},"*");});
a.addEventListener("ended",function(){
if(l===2){a.currentTime=0;a.play();return;}
if(l===1&&q.length>0){var av=[];for(var j=0;j<q.length;j++)if(j!==i)av.push(j);if(av.length>0){i=av[Math.floor(Math.random()*av.length)];a.src=BASE+"player/stream/"+q[i].id;a.load();a.play();s();}return;}
if(i<q.length-1){i++;a.src=BASE+"player/stream/"+q[i].id;a.load();a.play();s();}else{parent.postMessage({type:"ended"},"*");}
});
s();
parent.postMessage({type:"ready"},"*");
})();
</script>
</body>
</html>');
    }
}
