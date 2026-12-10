(function(){'use strict';
function initSiteHeader(){
  var nav=document.getElementById('site-nav'),toggle=document.getElementById('nav-toggle');
  if(!nav||!toggle||nav.dataset.navBound==='1')return;nav.dataset.navBound='1';
  var locked=false,lockedScrollY=0;
  function setScrollLock(lock,skipRestore){var body=document.body;if(lock===locked)return;
    if(lock){lockedScrollY=window.scrollY;body.style.position='fixed';body.style.top='-'+lockedScrollY+'px';body.style.insetInline='0';body.style.width='100%';locked=true;}
    else{body.style.position='';body.style.top='';body.style.insetInline='';body.style.width='';locked=false;if(skipRestore)return;void body.offsetHeight;window.scrollTo({top:lockedScrollY,left:0,behavior:'instant'});}}
  function setOpen(open,nav2){nav.dataset.open=open?'true':'false';toggle.setAttribute('aria-expanded',open?'true':'false');toggle.setAttribute('aria-label',open?'Close menu':'Open menu');setScrollLock(open&&window.matchMedia('(max-width: 767.98px)').matches,nav2===true);}
  toggle.addEventListener('click',function(){setOpen(nav.dataset.open!=='true');});
  nav.querySelectorAll('a').forEach(function(l){l.addEventListener('click',function(){setOpen(false);});});
  window.addEventListener('resize',function(){if(window.matchMedia('(min-width: 768px)').matches)setOpen(false);});
  var wrap=nav.closest('header'),lastY=window.scrollY,ticking=false,mq=window.matchMedia('(max-width: 767.98px)');
  function onScroll(){ticking=false;if(!wrap)return;var y=window.scrollY,h=nav.offsetHeight;
    if(!mq.matches||nav.dataset.open==='true'||y<=h){wrap.classList.remove('is-nav-hidden');lastY=y;return;}
    if(Math.abs(y-lastY)<6)return;wrap.classList.toggle('is-nav-hidden',y>lastY);lastY=y;}
  window.addEventListener('scroll',function(){if(!ticking){ticking=true;requestAnimationFrame(onScroll);}},{passive:true});
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',initSiteHeader);else initSiteHeader();
})();
