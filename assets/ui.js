const still=matchMedia('(prefers-reduced-motion: reduce)').matches;
// posisi kursor relatif terhadap elemen (0..1)
const pos=(e,el)=>{const r=el.getBoundingClientRect();return[(e.clientX-r.left)/r.width,(e.clientY-r.top)/r.height]};
if(!still){
 document.querySelectorAll('.tilt').forEach(c=>{
  c.addEventListener('pointermove',e=>{const[x,y]=pos(e,c);c.style.transform=`perspective(800px) rotateX(${(.5-y)*12}deg) rotateY(${(x-.5)*12}deg) translateY(-6px)`;c.style.setProperty('--x',x*100+'%');c.style.setProperty('--y',y*100+'%')});
  c.addEventListener('pointerleave',()=>c.style.transform='');
 });
 const hero=document.querySelector('.hero'),panel=document.querySelector('.panel');
 if(hero){
  hero.addEventListener('pointermove',e=>{const[x,y]=pos(e,hero);panel.style.setProperty('--ry',-16+(x-.5)*18+'deg');panel.style.setProperty('--rx',7+(.5-y)*14+'deg')});
  hero.addEventListener('pointerleave',()=>panel.removeAttribute('style'));
 }
}
document.querySelectorAll('input[name=unit]').forEach(i=>i.addEventListener('change',()=>document.querySelector('.picked').textContent='Slot dipilih: '+i.nextElementSibling.firstChild.textContent));

// sidebar geser di layar kecil
const burger=document.querySelector('.burger');
const menu=open=>{document.body.classList.toggle('menu',open);burger.setAttribute('aria-expanded',open)};
burger.addEventListener('click',e=>{e.stopPropagation();menu(!document.body.classList.contains('menu'))});
// klik di luar sidebar atau tombol Escape menutup menu
document.addEventListener('click',e=>{
 if(!document.body.classList.contains('menu')||e.target.closest('header nav a, header nav button'))return;
 if(e.target.closest('header nav')&&e.target.tagName!=='NAV')return;
 e.preventDefault();e.stopPropagation();menu(false);
},true);
addEventListener('keydown',e=>{if(e.key==='Escape')menu(false)});