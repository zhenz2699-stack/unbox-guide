<?php
/**
 * Plugin Name: UNBOX Risk Banner Magnet Lines
 * Description: Adds a restrained, cursor-responsive Magnet Lines canvas to the Risk Observation banner only.
 * Version: 1.0.0
 * Author: UNBOX
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_footer', function () {
    $path = isset($_SERVER['REQUEST_URI']) ? parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH) : '';
    if (untrailingslashit($path) !== '/risks') {
        return;
    }
    ?>
    <style id="unbox-risk-magnet-lines-css">
      .unbox-risk-magnet-host{position:relative;isolation:isolate;overflow:hidden}
      .unbox-risk-magnet-canvas{position:absolute;inset:0;width:100%;height:100%;z-index:0;pointer-events:none;display:block}
      .unbox-risk-magnet-host > :not(.unbox-risk-magnet-canvas){position:relative;z-index:1}
      @media (prefers-reduced-motion:reduce){.unbox-risk-magnet-canvas{display:none}}
    </style>
    <script id="unbox-risk-magnet-lines-js">
    (() => {
      'use strict';
      const start = () => {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const heading = [...document.querySelectorAll('h1')].find(el => el.textContent.trim().replace(/\s+/g,'') === '风险观察');
        if (!heading) return;

        let host = heading;
        for (let i = 0; i < 6 && host.parentElement; i++) {
          host = host.parentElement;
          const rect = host.getBoundingClientRect();
          const bg = getComputedStyle(host).backgroundImage;
          if (rect.width > 520 && rect.height > 150 && bg && bg !== 'none' && bg.includes('gradient')) break;
        }
        if (host === heading || host.getBoundingClientRect().height < 140) host = heading.parentElement?.parentElement || heading.parentElement;
        if (!host || host.querySelector('.unbox-risk-magnet-canvas')) return;

        host.classList.add('unbox-risk-magnet-host');
        const canvas = document.createElement('canvas');
        canvas.className = 'unbox-risk-magnet-canvas';
        canvas.setAttribute('aria-hidden','true');
        host.prepend(canvas);
        const ctx = canvas.getContext('2d', {alpha:true});
        if (!ctx) { canvas.remove(); return; }

        const spacing = 35, lineWidth = 2, lineHeight = 20, radius = 320;
        const scatter = 0.25, baseAngle = -10 * Math.PI / 180 + Math.PI / 2;
        const pointer = {x:-9999,y:-9999,active:false};
        let width = 0, height = 0, dpr = 1, raf = 0, points = [];
        const clamp = (v,a,b) => Math.max(a,Math.min(b,v));
        const wrap = (v,p) => ((((v+p/2)%p)+p)%p)-p/2;

        const resize = () => {
          const rect = host.getBoundingClientRect();
          width = Math.max(1,rect.width);
          height = Math.max(1,rect.height);
          dpr = Math.min(window.devicePixelRatio || 1, window.innerWidth < 700 ? 1 : 1.5);
          canvas.width = Math.round(width*dpr);
          canvas.height = Math.round(height*dpr);
          points = [];
          const cols = Math.ceil(width/spacing)+1, rows = Math.ceil(height/spacing)+1;
          for(let y=0;y<rows;y++) for(let x=0;x<cols;x++) {
            const seed = Math.sin(x*127.1+y*311.7)*43758.5453;
            const random = seed-Math.floor(seed);
            points.push({x:x*spacing+spacing/2,y:y*spacing+spacing/2,rest:baseAngle+(random-.5)*Math.PI*scatter});
          }
          draw();
        };

        const draw = () => {
          raf = 0;
          ctx.setTransform(dpr,0,0,dpr,0,0);
          ctx.clearRect(0,0,width,height);
          ctx.lineWidth = lineWidth;
          ctx.lineCap = 'round';
          const local = host.getBoundingClientRect();
          for(const p of points) {
            const dx = pointer.x-p.x, dy = pointer.y-p.y;
            const distance = Math.hypot(dx,dy);
            const influence = pointer.active ? Math.exp(-(distance*distance)/(radius*radius)) : 0;
            const target = Math.atan2(dy,dx);
            const angle = p.rest + wrap(target-p.rest,Math.PI)*influence;
            const opacity = (0.25 + 0.75*influence) * clamp(Math.min(p.x,width-p.x)/(width*.35),0,1) * clamp(Math.min(p.y,height-p.y)/(height*.35),0,1);
            const edgeX = Math.min(p.x,width-p.x)/(width*.35);
            const edgeY = Math.min(p.y,height-p.y)/(height*.35);
            const edge = Math.min(1,Math.max(0,edgeX),Math.max(0,edgeY));
            ctx.strokeStyle = 'rgba(239,239,239,'+(opacity*(0.65+0.35*edge))+')';
            ctx.beginPath();
            ctx.moveTo(p.x-Math.cos(angle)*lineHeight/2,p.y-Math.sin(angle)*lineHeight/2);
            ctx.lineTo(p.x+Math.cos(angle)*lineHeight/2,p.y+Math.sin(angle)*lineHeight/2);
            ctx.stroke();
          }
        };

        const schedule = () => { if(!raf) raf=requestAnimationFrame(draw); };
        const move = event => {
          const rect = host.getBoundingClientRect();
          pointer.x = event.clientX-rect.left;
          pointer.y = event.clientY-rect.top;
          pointer.active = pointer.x>=0 && pointer.y>=0 && pointer.x<=width && pointer.y<=height;
          schedule();
        };
        const leave = () => { pointer.active=false; schedule(); };
        host.addEventListener('pointermove',move,{passive:true});
        host.addEventListener('pointerleave',leave,{passive:true});
        window.addEventListener('resize',resize,{passive:true});
        if('ResizeObserver' in window) new ResizeObserver(resize).observe(host);
        resize();
      };
      if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',start,{once:true});
      else start();
    })();
    </script>
    <?php
}, 99);
