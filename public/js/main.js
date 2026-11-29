(function(){
  var reduce=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches;
  var $=function(id){return document.getElementById(id)};
  /* hero slides */
  var sl=document.querySelectorAll('#hero-arch .slide'),names=['Embroidered sharara set','Mirror-work anarkali','Sweetheart blouse','Tie-up back blouse','Pearl organza kurti'],ix=0;
  $('plt').textContent=names[0];
  if(!reduce)setInterval(function(){sl[ix].classList.remove('on');ix=(ix+1)%sl.length;sl[ix].classList.add('on');$('plt').textContent=names[ix]},3400);
  /* dust */
  var d='';for(var i=0;i<16;i++)d+='<i style="left:'+(6+Math.random()*88)+'%;animation-delay:'+(-Math.random()*7)+'s;animation-duration:'+(5+Math.random()*5)+'s"></i>';$('dust').innerHTML=d;
  /* tilt */
  var aw=$('aw'),a3=$('a3');
  if(!reduce&&window.matchMedia&&matchMedia('(hover:hover)').matches){
    aw.addEventListener('pointermove',function(e){var r=aw.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;a3.style.transform='rotateY('+(x*18)+'deg) rotateX('+(-y*14)+'deg)'});
    aw.addEventListener('pointerleave',function(){a3.style.transform=''});
  }
  var mq=$('mq');mq.innerHTML+=mq.innerHTML;
  /* service menu */
  var pvd=$('pvd'),svs=document.querySelectorAll('#pv .sv');
  document.querySelectorAll('.mi').forEach(function(b,i){
    function pick(){document.querySelectorAll('.mi').forEach(function(x){x.classList.remove('on')});b.classList.add('on');svs.forEach(function(s,k){s.classList.toggle('on',k===i)});pvd.textContent=b.dataset.d}
    b.addEventListener('mouseenter',function(){if(window.matchMedia('(hover:hover)').matches)pick()});
    b.addEventListener('click',pick);b.addEventListener('focus',pick);
  });
  /* collection arches */
  var C=[['blouse-emb','Fancy','Boat neck'],['blouse-back','Designer','Tie-up back'],['frock','Frock','Girls & ladies'],['kurti','Dress','Kurti'],['lehenga','Festive','Lehenga'],['mannequin','Fitting','Mannequin'],['buttons','Details','Buttons'],['hanger','Ready','To collect'],['fabric','Fabric','Your cloth'],['machine','Stitching','Machine work']];
  var h='';C.forEach(function(c,i){h+='<div class="ac a'+(i%5)+' rv"><svg viewBox="0 0 200 200"><use href="#'+c[0]+'" width="200" height="200"/></svg><small>'+c[1]+'</small><b>'+c[2]+'</b></div>'});
  /* statement parallax */
  var stm=$('statement'),p1=$('pl1'),p2=$('pl2');
  function par(){if(!stm||window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;var r=stm.getBoundingClientRect(),c=(r.top+r.height/2-window.innerHeight/2);p1.style.translate='0 '+(c*-.18)+'px';p2.style.translate='0 '+(c*.22)+'px'}
  window.addEventListener('scroll',par,{passive:true});par();
  /* reveal */
  if('IntersectionObserver' in window){var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.1});document.querySelectorAll('.rv').forEach(function(el){io.observe(el)})}else document.querySelectorAll('.rv').forEach(function(el){el.classList.add('in')});
  /* silk threads */
  var cv=$('threads'),ctx=cv.getContext&&cv.getContext('2d');if(!ctx)return;
  var W,H,dpr,vis=true,mx=0;
  function size(){var r=cv.parentElement.getBoundingClientRect();dpr=Math.min(window.devicePixelRatio||1,2);W=r.width;H=r.height;cv.width=W*dpr;cv.height=H*dpr;ctx.setTransform(dpr,0,0,dpr,0,0)}
  function draw(t){ctx.clearRect(0,0,W,H);
    for(var i=0;i<18;i++){ctx.beginPath();
      for(var x=0;x<=W+12;x+=10){
        var y=H*.52+Math.sin(x*.0042+t*.0005+i*.32)*70+Math.sin(x*.0017-t*.0004+i*.21)*110+(i-9)*9+mx*(i-9)*2;
        if(x===0)ctx.moveTo(x,y);else ctx.lineTo(x,y)}
      ctx.strokeStyle='rgba(176,138,62,'+(.09+.025*(i%5))+')';ctx.lineWidth=i%6===0?1.6:1;ctx.stroke()}}
  size();window.addEventListener('resize',function(){size();draw(performance.now())});
  window.addEventListener('pointermove',function(e){mx=e.clientX/window.innerWidth-.5},{passive:true});
  if('IntersectionObserver' in window)new IntersectionObserver(function(e){vis=e[0].isIntersecting}).observe(cv.parentElement);
  if(reduce)draw(2000);else(function loop(t){requestAnimationFrame(loop);if(vis)draw(t)})(0);
})();