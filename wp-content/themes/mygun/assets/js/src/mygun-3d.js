/**
 * MyGun 3D: two small WebGL scenes for the home page, no libraries.
 *
 *  1. Hero    — the slide photos get real depth. Each photo has a depth map
 *               (assets/images/sliders/N-depth.webp); the shader shifts near
 *               and far pixels differently, lights the figure with a brass
 *               lamp that follows the pointer, and drifts dust behind it.
 *  2. Optic   — a rifle scope built from code. Scrolling turns it end-on,
 *               flies into the eyepiece and opens a view of the Caucasus.
 *
 * The photos in the markup stay as the first paint and as the fallback:
 * without WebGL or with reduced motion nothing here runs.
 */
(function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	function clamp(v, a, b) { return v < a ? a : (v > b ? b : v); }
	function ease(t) { return t * t * (3 - 2 * t); }
	function seg(p, a, b) { return ease(clamp((p - a) / (b - a), 0, 1)); }
	function whenIdle(fn) {
		var run = function () { (window.requestIdleCallback || function (cb) { setTimeout(cb, 60); })(fn, { timeout: 1500 }); };
		if (doc.readyState === 'complete') { run(); } else { window.addEventListener('load', run); }
	}

	function context(canvas, opts) {
		return canvas.getContext('webgl', opts);
	}
	function program(gl, vs, fs) {
		var p = gl.createProgram();
		[[gl.VERTEX_SHADER, vs], [gl.FRAGMENT_SHADER, fs]].forEach(function (s) {
			var sh = gl.createShader(s[0]);
			gl.shaderSource(sh, s[1]);
			gl.compileShader(sh);
			gl.attachShader(p, sh);
		});
		gl.linkProgram(p);
		if (!gl.getProgramParameter(p, gl.LINK_STATUS)) { return null; }
		var u = {};
		var n = gl.getProgramParameter(p, gl.ACTIVE_UNIFORMS);
		for (var i = 0; i < n; i++) {
			var name = gl.getActiveUniform(p, i).name;
			u[name] = gl.getUniformLocation(p, name);
		}
		return { p: p, u: u };
	}
	// Keep the drawing buffer in step with the layout size without reading layout every frame.
	function fit(canvas, max) {
		var set = function () {
			var dpr = Math.min(window.devicePixelRatio || 1, max);
			canvas.cssW = canvas.clientWidth;
			canvas.cssH = canvas.clientHeight;
			canvas.width = Math.round(canvas.cssW * dpr);
			canvas.height = Math.round(canvas.cssH * dpr);
		};
		set();
		if ('ResizeObserver' in window) { new ResizeObserver(set).observe(canvas); }
	}
	// Runs draw() every frame only while the element is on screen and the tab is visible.
	function loop(el, draw) {
		var visible = false;
		var raf = 0;
		function frame(t) { raf = 0; if (draw(t) !== false) { kick(); } }
		function kick() { if (visible && !doc.hidden && !raf) { raf = requestAnimationFrame(frame); } }
		new IntersectionObserver(function (e) { visible = e[e.length - 1].isIntersecting; kick(); }).observe(el);
		doc.addEventListener('visibilitychange', kick);
		return kick;
	}

	/* ==================================================================
	 * 1. Hero
	 * ================================================================== */
	var QUAD = 'attribute vec2 a;varying vec2 v;void main(){v=a*.5+.5;gl_Position=vec4(a,0.,1.);}';

	var HERO_FS = [
		'precision highp float;',
		'varying vec2 v;',
		'uniform sampler2D iA,dA,iB,dB;',
		'uniform vec2 res,pos,view,lamp;',
		'uniform float mixv,time,zoom,lift;',
		'uniform vec2 arA,arB;',
		// Same crop as object-fit: cover with object-position.
		'vec2 cover(vec2 ar){float r=res.x/res.y,i=ar.x/ar.y;vec2 s=r>i?vec2(1.,i/r):vec2(r/i,1.);',
		' vec2 p=vec2(v.x,1.-v.y);p=(p-.5)/zoom+.5;return p*s+(1.-s)*pos;}',
		'float hash(vec2 p){return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5453);}',
		// March through the depth map along the view offset.
		'vec2 march(sampler2D d,vec2 uv){vec2 st=view/10.;vec2 p=uv-view*.55;float h=0.;',
		' for(int i=0;i<10;i++){float s=texture2D(d,p).r;if(s<=h)break;p+=st;h+=.1;}return p;}',
		'float dust(vec2 p,float size,float seed){p.y-=time*.018*(1.+seed);p.x+=sin(time*.12+seed*9.)*.05;',
		' vec2 g=p*size;vec2 c=floor(g);float r=hash(c+seed);vec2 o=vec2(hash(c+seed+3.1),hash(c+seed+7.7))*.6+.2;',
		' float d=length(fract(g)-o);return smoothstep(.055*r+.012,0.,d)*step(.72,r)*(.55+.45*sin(time*.8+r*40.));}',
		'vec3 shade(sampler2D im,sampler2D dm,vec2 ar){',
		' vec2 uv=march(dm,cover(ar));vec3 c=texture2D(im,uv).rgb;float d=texture2D(dm,uv).r;',
		' vec2 e=vec2(.006,.009);',
		' vec2 g=vec2(texture2D(dm,uv+vec2(e.x,0.)).r-texture2D(dm,uv-vec2(e.x,0.)).r,texture2D(dm,uv+vec2(0.,e.y)).r-texture2D(dm,uv-vec2(0.,e.y)).r);',
		' vec3 n=normalize(vec3(-g*3.2,1.));',
		' vec2 q=vec2(v.x,1.-v.y);vec3 l=vec3((lamp-q)*vec2(res.x/res.y,1.),.38);float a=1./(1.+dot(l,l)*3.4);l=normalize(l);',
		' float dif=max(dot(n,l),0.);float rim=pow(1.-n.z,1.4)*max(dot(n.xy,l.xy),0.);',
		' float fg=smoothstep(.3,.6,d);',
		' vec3 brass=vec3(1.,.80,.50);',
		' c=pow(c,vec3(lift));',
		' c*=.82+brass*dif*a*(.5+1.25*fg);c+=brass*rim*a*fg*.5;',
		// Haze and dust live between the backdrop and the figure.
		' vec2 pp=vec2(q.x*res.x/res.y,q.y);',
		' float far=dust(pp+view*1.2,9.,.37)+dust(pp+view*2.4,6.,.81);',
		' c+=brass*(far*.55*(.35+a)+a*.045)*(1.-fg);',
		' c+=brass*dust(pp-view*5.,3.4,.13)*.35*(.3+a);',
		' return c;}',
		'void main(){vec3 a=shade(iA,dA,arA);',
		// Slides dissolve through depth: the backdrop changes first, the figure last.
		' if(mixv>0.){vec3 b=shade(iB,dB,arB);float d=texture2D(dA,cover(arA)).r*.6+texture2D(dB,cover(arB)).r*.4;',
		'  float k=smoothstep(d*.62,d*.62+.38,mixv);a=mix(a,b,k);a+=vec3(1.,.8,.5)*k*(1.-k)*.35;}',
		' a+=(hash(v*res+fract(time))-.5)*.022;gl_FragColor=vec4(a,1.);}'
	].join('\n');

	function hero() {
		var el = doc.querySelector('.mg-hero');
		if (!el) { return; }
		var slides = [].slice.call(el.querySelectorAll('.mg-hero-slide'));
		var imgs = slides.map(function (s) { return s.querySelector('.mg-hero-img'); });
		if (!imgs.length || !imgs.every(function (i) { return i && i.dataset.depth; })) { return; }

		var canvas = doc.createElement('canvas');
		canvas.className = 'mg-hero-canvas';
		canvas.setAttribute('aria-hidden', 'true');
		el.insertBefore(canvas, el.firstChild);
		var gl = context(canvas, { alpha: false, antialias: false, powerPreference: 'low-power' });
		var pr = gl && program(gl, QUAD, HERO_FS);
		if (!pr) { canvas.remove(); return; }
		gl.useProgram(pr.p);
		gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
		gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
		gl.enableVertexAttribArray(0);
		gl.vertexAttribPointer(gl.getAttribLocation(pr.p, 'a'), 2, gl.FLOAT, false, 0, 0);
		['iA', 'dA', 'iB', 'dB'].forEach(function (n, i) { gl.uniform1i(pr.u[n], i); });

		function tex(img) {
			var t = gl.createTexture();
			gl.bindTexture(gl.TEXTURE_2D, t);
			gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, img);
			gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
			gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
			gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
			return t;
		}
		var sets = [];
		function load(i) {
			if (sets[i]) { return sets[i]; }
			var src = imgs[i];
			src.loading = 'eager';
			var dm = new Image();
			dm.src = src.dataset.depth;
			sets[i] = Promise.all([src.decode(), dm.decode()]).then(function () {
				gl.activeTexture(gl.TEXTURE4);
				return { i: tex(src), d: tex(dm), w: src.naturalWidth, h: src.naturalHeight };
			});
			return sets[i];
		}

		var cur = null;
		var next = null;
		var started = 0;
		var queue = Promise.resolve();
		var px = 0, py = 0, tx = 0, ty = 0;
		var lx = 0.72, ly = 0.3;
		var touched = 0;

		el.addEventListener('mg:slide', function (e) {
			queue = queue.then(function () { return load(e.detail.index); }).then(function (s) {
				if (next) { cur = next; }
				if (s !== cur) { next = s; started = 0; }
			}).catch(function () {});
		});
		if (fine) {
			el.addEventListener('pointermove', function (e) {
				var r = el.getBoundingClientRect();
				tx = (e.clientX - r.left) / r.width - 0.5;
				ty = (e.clientY - r.top) / r.height - 0.5;
				touched = performance.now();
			}, { passive: true });
		} else {
			// Phones: the tilt of the device takes the pointer's place where it needs no permission.
			window.addEventListener('deviceorientation', function (e) {
				if (e.gamma === null) { return; }
				tx = clamp(e.gamma / 50, -0.5, 0.5);
				ty = clamp((e.beta - 45) / 60, -0.5, 0.5);
				touched = performance.now();
			}, { passive: true });
		}

		var last = 0;
		function bind(unit, t) { gl.activeTexture(gl.TEXTURE0 + unit); gl.bindTexture(gl.TEXTURE_2D, t); }
		function draw(t) {
			// 30 fps is plenty for a slow drift on phones and saves battery.
			if (!fine && t - last < 30) { return; }
			var dt = Math.min((t - last) / 1000, 0.1) || 0.016;
			last = t;
			var s = t / 1000;
			if (t - touched > 3500) {
				tx = Math.sin(s * 0.35) * 0.32;
				ty = Math.sin(s * 0.27 + 1) * 0.2;
			}
			var k = 1 - Math.exp(-dt * 4);
			px += (tx - px) * k;
			py += (ty - py) * k;
			lx += (clamp(px + 0.5, 0.35, 1) * 0.8 + 0.18 - lx) * k;
			ly += (py + 0.42 - ly) * k;
			if (fine) {
				el.style.setProperty('--mg-px', px.toFixed(3));
				el.style.setProperty('--mg-py', py.toFixed(3));
			}

			var scroll = clamp(window.scrollY / canvas.cssH, 0, 1);
			gl.viewport(0, 0, canvas.width, canvas.height);
			var m = 0;
			if (next) {
				if (!started) { started = t; }
				m = clamp((t - started) / 1300, 0, 1);
				if (m >= 1) { cur = next; next = null; m = 0; }
			}
			var b = next || cur;
			bind(0, cur.i); bind(1, cur.d); bind(2, b.i); bind(3, b.d);
			gl.uniform2f(pr.u.arA, cur.w, cur.h);
			gl.uniform2f(pr.u.arB, b.w, b.h);
			gl.uniform2f(pr.u.res, canvas.width, canvas.height);
			var narrow = canvas.cssW < 700;
			gl.uniform2f(pr.u.pos, narrow ? 0.5 : 0.7, narrow ? 0.2 : 0.3);
			gl.uniform2f(pr.u.view, px * 0.05, py * 0.035 + scroll * 0.09);
			gl.uniform2f(pr.u.lamp, lx, ly);
			gl.uniform1f(pr.u.mixv, ease(m));
			gl.uniform1f(pr.u.time, s % 600);
			gl.uniform1f(pr.u.zoom, 1.07 + scroll * 0.12);
			gl.uniform1f(pr.u.lift, 0.74);
			gl.drawArrays(gl.TRIANGLES, 0, 3);
			if (!el.classList.contains('is-3d')) { el.classList.add('is-3d'); }
		}

		var first = Math.max(0, slides.findIndex(function (s) { return s.classList.contains('is-active'); }));
		canvas.addEventListener('webglcontextlost', function () { el.classList.remove('is-3d'); canvas.remove(); });
		load(first).then(function (s) { cur = s; fit(canvas, fine ? 1.5 : 1.25); loop(el, draw); }).catch(function () { canvas.remove(); });
	}

	/* ==================================================================
	 * 2. Optic
	 * ================================================================== */
	var SCOPE_VS = [
		'attribute vec3 p,n;attribute vec4 m;',
		'uniform mat4 mv,pj;varying vec3 vp,vn,vo;varying vec4 vm;',
		'void main(){vec4 q=mv*vec4(p,1.);vp=q.xyz;vn=mat3(mv[0].xyz,mv[1].xyz,mv[2].xyz)*n;vo=p;vm=m;gl_Position=pj*q;}'
	].join('\n');

	// m = (material, knurl count, angle, unused). Materials: 0 anodised, 1 brass, 2 glass, 3 engraved dial.
	var SCOPE_FS = [
		'precision highp float;varying vec3 vp,vn,vo;varying vec4 vm;uniform float fade,spin;',
		'float box(vec3 r,vec3 d,float w,float s){return smoothstep(w-s,w+s,dot(r,normalize(d)));}',
		// A dark studio: long softbox above, warm strip on the right, cool rim behind.
		'vec3 env(vec3 r,float ro){float s=.03+ro*.3;',
		' float top=smoothstep(.34-s,.34+s,r.y)*smoothstep(.62+s,.62-s,abs(r.x*.9+.15))*smoothstep(1.05,.55,r.y);',
		' vec3 c=vec3(.035,.04,.05)+vec3(.02)*r.y;',
		' c+=vec3(1.,.97,.92)*top*1.25;',
		' c+=vec3(1.,.70,.34)*box(r,vec3(.9,.05,.35),.86,s)*1.5;',
		' c+=vec3(.42,.58,.85)*box(r,vec3(-.9,-.25,.1),.84,s)*.9;',
		' c+=vec3(.9,.75,.5)*box(r,vec3(.1,-.9,.4),.93,s)*.35;return c;}',
		'void main(){vec3 n=normalize(vn),v=normalize(-vp);float mt=vm.x;vec3 c;',
		' if(vm.y>0.&&mt<2.5){float k=sin(vm.z*vm.y);vec3 t=normalize(cross(n,vec3(.31,.52,.79)));n=normalize(n+t*k*.42);}',
		' if(dot(n,v)<0.)n=-n;',
		' vec3 r=reflect(-v,n);float f=pow(1.-max(dot(n,v),0.),4.);',
		' if(mt<.5||mt>2.5){float g=fract(sin(dot(floor(vo*150.),vec3(12.9,78.2,37.7)))*43758.5);',
		'  c=vec3(.062,.066,.075)*(1.+g*.25)*(.5+.9*max(dot(n,normalize(vec3(.3,.8,.6))),0.));',
		'  c+=env(r,.5)*(.34+f*.9);',
		'  if(mt>2.5){float a=fract(vm.z/6.28318*40.);float big=step(fract(vm.z/6.28318*8.),.2);',
		'   float mk=step(abs(a-.5),.09)*step(vm.w,.35+big*.3);c=mix(c,vec3(.92,.9,.84),mk*.85);}',
		' }else if(mt<1.5){c=vec3(.82,.60,.28)*env(r,.22)*1.5+vec3(.10,.07,.03)+f*.2;}',
		' else{float d=length(vo.xy)/.9;vec3 co=mix(vec3(.30,.12,.62),vec3(.95,.45,.12),smoothstep(-.6,.7,r.x+r.y*.5));',
		'  c=vec3(.006,.008,.014)+env(r,.02)*.55+co*(.10+.55*f+.25*smoothstep(.55,1.,d));',
		'  float gl=smoothstep(.10,.0,abs(length(vo.xy-vec2(.2,.25))-.34));c+=co*gl*.16;}',
		' c=c/(1.+c*.35);gl_FragColor=vec4(pow(c,vec3(.80))*fade,fade);}'
	].join('\n');

	// The view through the glass: Caucasus ridges at dusk, in parallax.
	var VIEW_FS = [
		'precision highp float;varying vec2 v;uniform vec2 res,pan,eye;uniform float rad,time,p,soft;',
		// No sin() here: GPUs round it differently from cell to cell, which cuts the ridges with vertical steps.
		'float h1(float x){x=fract(x*.1031);x*=x+33.33;x*=x+x;return fract(x);}',
		'float h2(vec2 x){vec3 q=fract(vec3(x.xyx)*.1031);q+=dot(q,q.yzx+33.33);return fract((q.x+q.y)*q.z);}',
		'float n1(float x){float i=floor(x),f=fract(x);f=f*f*(3.-2.*f);return mix(h1(i),h1(i+1.),f);}',
		'float n2(vec2 x){vec2 i=floor(x),f=fract(x);f=f*f*(3.-2.*f);return mix(mix(h2(i),h2(i+vec2(1,0)),f.x),mix(h2(i+vec2(0,1)),h2(i+vec2(1,1)),f.x),f.y);}',
		'float ridge(float x){float s=0.,a=.5;for(int i=0;i<7;i++){s+=a*(1.-abs(n1(x)*2.-1.));x=x*2.03+17.3;a*=.48;}return s;}',
		'float fbm(vec2 x){return n2(x)*.5+n2(x*2.1+3.)*.3+n2(x*4.3+9.)*.2;}',
		'void main(){vec2 px=v*res;float R=length(px-eye*res)/rad;if(R>1.){gl_FragColor=vec4(0.);return;}',
		' vec2 q=(px-res*.5)/min(res.y,res.x*1.35);',
		' float z=mix(1.35,1.,p);q*=z;q*=1.+.05*dot(q,q);',
		' vec3 c=mix(vec3(.98,.70,.36),vec3(.15,.19,.29),smoothstep(-.12,.52,q.y));',
		' vec2 sun=vec2(.30,.075)+pan*.05;float sd=length(q-sun);c+=vec3(1.,.66,.3)*(.30*exp(-sd*6.)+.6*exp(-sd*34.));',
		' c+=vec3(1.,.72,.45)*.16*smoothstep(.45,.85,fbm(vec2(q.x*2.+time*.012,q.y*9.)));',
		' for(int i=0;i<5;i++){float f=float(i)/4.;',
		'  float x=q.x*(1.15+f*.9)+pan.x*(.05+f*.5)+float(i)*13.7+2.;',
		'  float base=mix(.02,-.44,f)+pan.y*(.02+f*.12);float amp=mix(.27,.13,f);',
		'  float h=base+(ridge(x*1.5)-.52)*amp*1.3;',
		'  if(i>2)h+=.022*(1.-f*.3)*abs(fract(x*38.)-.5)*(.4+n1(x*38.));',
		'  float e=smoothstep(.0022,-.0022,q.y-h);',
		'  vec3 k=mix(vec3(.60,.46,.40),vec3(.020,.027,.034),pow(f,.62));',
		// Snow on the far range, lit from the sun side.
		'  if(i<2){float dep=h-q.y;vec2 w=vec2(x*9.+dep*14.,dep*30.);float sn=fbm(w);float s=fbm(w*1.7+vec2(.35,0.))-fbm(w*1.7-vec2(.35,0.));',
		'   k=mix(k,vec3(1.,.83,.66),smoothstep(.12,.0,dep+sn*.12-.05)*(.30+.70*smoothstep(-.10,.16,s)));}',
		'  k=mix(k,vec3(.88,.62,.40),.60*(1.-f)*smoothstep(h,h-.24,q.y));',
		'  c=mix(c,k,e);}',
		' c+=vec3(.9,.62,.38)*.10*fbm(vec2(q.x*2.4-time*.02,q.y*5.))*smoothstep(.02,-.28,q.y);',
		// Eyepiece: dark ring, slight colour fringe; both leave as the view opens up.
		' float vg=smoothstep(1.,.80-soft*.1,R);c*=mix(vg,1.,soft*.0);',
		' c=mix(c,c*vec3(1.08,.95,.86),smoothstep(.7,1.,R));',
		' c*=1.-.35*dot(q,q);c+=(h2(px+fract(time))-.5)*.02;',
		' float a=smoothstep(1.,1.-2./rad,R);gl_FragColor=vec4(c*a,a);}'
	].join('\n');

	function scopeMesh() {
		var P = [], N = [], M = [], I = [];
		// Lathe around an axis. prof: [z, r, material, knurl] rows; a null row breaks the surface.
		function lathe(prof, segs, axis, off) {
			for (var i = 0; i < prof.length - 1; i++) {
				var a = prof[i], b = prof[i + 1];
				if (!a || !b) { continue; }
				var dz = b[0] - a[0], dr = b[1] - a[1];
				var len = Math.hypot(dz, dr) || 1;
				var nz = -dr / len, nr = dz / len;
				var base = P.length / 3;
				for (var s = 0; s <= segs; s++) {
					var t = s / segs * Math.PI * 2, cs = Math.cos(t), sn = Math.sin(t);
					[a, b].forEach(function (q, e) {
						var v = [cs * q[1], sn * q[1], q[0]], n = [cs * nr, sn * nr, nz];
						if (axis === 'y') { v = [v[0], v[2], -v[1]]; n = [n[0], n[2], -n[1]]; }
						if (axis === 'x') { v = [v[2], v[0], v[1]]; n = [n[2], n[0], n[1]]; }
						P.push(v[0] + off[0], v[1] + off[1], v[2] + off[2]);
						N.push(n[0], n[1], n[2]);
						M.push(b[2] || 0, b[3] || 0, t, e);
					});
					if (s < segs) { var o = base + s * 2; I.push(o, o + 2, o + 1, o + 1, o + 2, o + 3); }
				}
			}
		}
		function block(x0, x1, y0, y1, z0, z1) {
			[[0, 1, 2], [1, 2, 0], [2, 0, 1]].forEach(function (ax) {
				[0, 1].forEach(function (side) {
					var lo = [x0, y0, z0], hi = [x1, y1, z1], base = P.length / 3;
					[[0, 0], [1, 0], [0, 1], [1, 1]].forEach(function (c) {
						var v = [], n = [0, 0, 0];
						v[ax[0]] = side ? hi[ax[0]] : lo[ax[0]];
						v[ax[1]] = c[0] ? hi[ax[1]] : lo[ax[1]];
						v[ax[2]] = c[1] ? hi[ax[2]] : lo[ax[2]];
						n[ax[0]] = side ? 1 : -1;
						P.push(v[0], v[1], v[2]); N.push(n[0], n[1], n[2]); M.push(0, 0, 0, 0);
					});
					I.push(base, base + 1, base + 2, base + 1, base + 3, base + 2);
				});
			});
		}
		var O = [0, 0, 0];
		// Body, eyepiece (z < 0) to objective (z > 0).
		lathe([
			[-3.30, .60], [-3.36, .66], [-3.34, .72], [-3.16, .74, 0, 0], [-3.14, .74], [-2.92, .74, 0, 60], [-2.90, .72], [-2.86, .72, 1], [-2.84, .74],
			[-2.40, .73], [-2.12, .60], [-2.10, .64], [-1.74, .64, 0, 44], [-1.72, .60], [-1.66, .56], [-1.62, .47], [1.30, .47],
			[2.02, .78], [2.10, .80], [2.96, .82], [2.98, .84], [3.02, .84, 1], [3.04, .85], [3.36, .86, 0, 0], [3.40, .84], [3.38, .78], [3.16, .75]
		], 72, 'z', O);
		// Inside of the eyepiece and the glass.
		lathe([[-3.18, .52], [-3.30, .60]], 72, 'z', O);
		lathe([[-3.17, .001, 2], [-3.19, .2, 2], [-3.18, .54, 2]], 48, 'z', O);
		lathe([[3.17, .76, 2], [3.24, .5, 2], [3.27, .25, 2], [3.28, .001, 2]], 48, 'z', O);
		// Saddle and turrets.
		lathe([[-.46, .47], [-.42, .56], [.42, .56], [.46, .47]], 56, 'z', O);
		var dial = [[.40, .36], [.60, .36], [.62, .33], [.66, .33], [.67, .37], [.80, .37, 3], [1.02, .37, 0, 34], [1.05, .34], [1.05, .20], [1.06, .19, 1], [1.06, .001, 1]];
		lathe(dial, 56, 'y', O);
		lathe(dial.map(function (r) { return [r[0], r[1] * .92].concat(r.slice(2)); }), 56, 'x', O);
		// Mounting rings and rail.
		[-1.12, .98].forEach(function (z) {
			lathe([[z - .17, .47], [z - .17, .57], [z + .17, .57], [z + .17, .47]], 56, 'z', O);
			block(-.30, .30, -.86, -.44, z - .17, z + .17);
			block(.50, .66, -.12, .12, z - .13, z + .13);
			block(-.66, -.50, -.12, .12, z - .13, z + .13);
			lathe([[.64, .09], [.72, .09, 1], [.72, .001, 1]], 6, 'x', [0, 0, z]);
		});
		block(-.34, .34, -1.02, -.86, -1.75, 1.62);
		for (var z = -1.70; z < 1.5; z += .26) { block(-.34, .34, -.88, -.80, z, z + .13); }

		var inter = new Float32Array(P.length / 3 * 10);
		for (var i = 0; i < P.length / 3; i++) {
			inter.set([P[i * 3], P[i * 3 + 1], P[i * 3 + 2], N[i * 3], N[i * 3 + 1], N[i * 3 + 2], M[i * 4], M[i * 4 + 1], M[i * 4 + 2], M[i * 4 + 3]], i * 10);
		}
		return { v: inter, i: new Uint16Array(I) };
	}

	// Column-major: translate(x, y, z) * rotX(a) * rotY(b).
	function modelView(x, y, z, a, b, s) {
		var ca = Math.cos(a), sa = Math.sin(a), cb = Math.cos(b), sb = Math.sin(b);
		return new Float32Array([
			cb * s, sa * sb * s, -ca * sb * s, 0,
			0, ca * s, sa * s, 0,
			sb * s, -sa * cb * s, ca * cb * s, 0,
			x, y, z, 1
		]);
	}

	function optic() {
		var el = doc.querySelector('.mg-optic');
		if (!el) { return; }
		var stage = el.querySelector('.mg-optic-stage');
		var canvas = el.querySelector('canvas');
		var gl = context(canvas, { alpha: true, antialias: true, premultipliedAlpha: true });
		var body = gl && program(gl, SCOPE_VS, SCOPE_FS);
		var view = gl && program(gl, QUAD, VIEW_FS);
		if (!body || !view) { el.classList.add('is-static'); return; }

		var mesh = scopeMesh();
		var vb = gl.createBuffer(), ib = gl.createBuffer(), qb = gl.createBuffer();
		gl.bindBuffer(gl.ARRAY_BUFFER, vb);
		gl.bufferData(gl.ARRAY_BUFFER, mesh.v, gl.STATIC_DRAW);
		gl.bindBuffer(gl.ARRAY_BUFFER, qb);
		gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
		gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, ib);
		gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, mesh.i, gl.STATIC_DRAW);
		gl.enable(gl.BLEND);
		gl.blendFunc(gl.ONE, gl.ONE_MINUS_SRC_ALPHA);

		var p = -1;
		var mx = 0, my = 0, sx = 0, sy = 0;
		if (fine) {
			stage.addEventListener('pointermove', function (e) {
				mx = e.clientX / window.innerWidth - 0.5;
				my = e.clientY / window.innerHeight - 0.5;
			}, { passive: true });
		}
		var last = 0;
		function target() {
			var r = el.getBoundingClientRect();
			return clamp(-r.top / Math.max(1, r.height - stage.offsetHeight), 0, 1);
		}
		function attr(pr, name, size, off, stride) {
			var l = gl.getAttribLocation(pr.p, name);
			if (l < 0) { return; }
			gl.enableVertexAttribArray(l);
			gl.vertexAttribPointer(l, size, gl.FLOAT, false, stride, off);
		}
		function draw(t) {
			if (!fine && t - last < 24) { return; }
			var dt = Math.min((t - last) / 1000, 0.1);
			last = t;
			var s = t / 1000;
			var to = target();
			p = p < 0 ? to : p + (to - p) * (1 - Math.exp(-dt * 9));
			sx += (mx - sx) * (1 - Math.exp(-dt * 4));
			sy += (my - sy) * (1 - Math.exp(-dt * 4));

			var W = canvas.width, H = canvas.height, ar = W / H;
			gl.viewport(0, 0, W, H);
			gl.clearColor(0, 0, 0, 0);
			gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);

			var turn = seg(p, 0.02, 0.46);
			var dive = seg(p, 0.36, 0.68);
			var open = seg(p, 0.50, 0.76);
			var narrow = ar < 0.9;

			// Side view first (muzzle end to the left), then straight into the eyepiece.
			var idle = 1 - turn;
			var ry = -Math.PI + (narrow ? 1.02 : 1.16) * idle + (sx * 0.5 + Math.sin(s * 0.4) * 0.07) * idle;
			var rx = 0.30 * idle + (sy * 0.3 + Math.sin(s * 0.31) * 0.03) * idle;
			var fl = 2.4;
			var far = narrow ? 19 : Math.max(9.8, 16.5 - ar * 4.2);
			var dist = far + (4.35 - far) * dive;
			var ox = (narrow ? 0 : clamp(ar * 1.28, 1.2, 2.6)) * idle;
			var oy = (narrow ? 1.6 : -0.05) * idle;
			var fade = 1 - seg(p, 0.60, 0.70);

			if (fade > 0.001) {
				gl.enable(gl.DEPTH_TEST);
				gl.useProgram(body.p);
				gl.bindBuffer(gl.ARRAY_BUFFER, vb);
				attr(body, 'p', 3, 0, 40); attr(body, 'n', 3, 12, 40); attr(body, 'm', 4, 24, 40);
				var nr = 0.1, fr = 60;
				gl.uniformMatrix4fv(body.u.pj, false, new Float32Array([fl / ar, 0, 0, 0, 0, fl, 0, 0, 0, 0, (fr + nr) / (nr - fr), -1, 0, 0, 2 * fr * nr / (nr - fr), 0]));
				gl.uniformMatrix4fv(body.u.mv, false, modelView(ox, oy, -dist, rx, ry, 1));
				gl.uniform1f(body.u.fade, fade);
				gl.drawElements(gl.TRIANGLES, mesh.i.length, gl.UNSIGNED_SHORT, 0);
				gl.disable(gl.DEPTH_TEST);
			}

			// Radius of the eyepiece glass on screen, then past the corners.
			var glass = 0.525 * fl / (dist - 3.18) * H / 2;
			var full = Math.hypot(W, H) * 0.56;
			var rad = (glass + (full - glass) * open) * seg(p, 0.40, 0.47);
			if (rad > 2) {
				gl.useProgram(view.p);
				gl.disableVertexAttribArray(1); gl.disableVertexAttribArray(2);
				gl.bindBuffer(gl.ARRAY_BUFFER, qb);
				attr(view, 'a', 2, 0, 8);
				gl.uniform2f(view.u.res, W, H);
				gl.uniform2f(view.u.eye, 0.5, 0.5);
				gl.uniform2f(view.u.pan, sx * 0.5 + (p - 0.7) * 0.5, sy * -0.35 + (1 - p) * 0.5);
				gl.uniform1f(view.u.rad, rad);
				gl.uniform1f(view.u.p, p);
				gl.uniform1f(view.u.time, s % 900);
				gl.uniform1f(view.u.soft, open);
				gl.drawArrays(gl.TRIANGLES, 0, 3);
			}
			var st = stage.style;
			st.setProperty('--in', (1 - seg(p, 0.10, 0.30)).toFixed(3));
			st.setProperty('--ret', (seg(p, 0.44, 0.56)).toFixed(3));
			st.setProperty('--retk', (seg(p, 0.44, 0.80)).toFixed(3));
			st.setProperty('--out', seg(p, 0.70, 0.86).toFixed(3));
			stage.classList.toggle('is-open', p > 0.74);
		}
		canvas.addEventListener('webglcontextlost', function () { el.classList.add('is-static'); });
		fit(canvas, fine ? 1.75 : 1.5);
		loop(stage, draw);
	}

	if (reduce || !('IntersectionObserver' in window)) {
		var o = doc.querySelector('.mg-optic');
		if (o) { o.classList.add('is-static'); }
		return;
	}
	if (fine) {
		whenIdle(hero);
	} else {
		// Phones: the photo is already there; start the 3D view with the first touch or
		// scroll, so opening the page stays fast and an idle tab costs no battery.
		var evs = ['touchstart', 'scroll', 'pointerdown'];
		var go = function () {
			evs.forEach(function (n) { window.removeEventListener(n, go); });
			whenIdle(hero);
		};
		evs.forEach(function (n) { window.addEventListener(n, go, { passive: true }); });
	}
	var near = doc.querySelector('.mg-optic');
	if (near) {
		var io = new IntersectionObserver(function (e) {
			if (e[e.length - 1].isIntersecting) { io.disconnect(); optic(); }
		}, { rootMargin: '900px 0px' });
		io.observe(near);
	}
	root.classList.add('mg-3d');
})();
