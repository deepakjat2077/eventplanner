# -*- coding: utf-8 -*-
"""Generates assets/img/art/baraat.svg - the animated baraat procession."""
import io, sys
INK, G, P = "#2b1420", 330.0, []

def legs(x, s, hem, delay, thick=5.0, gap=7.0):
    o = []
    for i in range(2):
        cls = "leg-a" if i == 0 else "leg-b"
        off = (i - 0.5) * gap * s
        o.append(f'<path class="{cls}" style="animation-delay:{delay - i*0.45:.2f}s" '
                 f'd="M{x+off-thick*s/2:.1f} {G-hem*s:.1f} h{thick*s:.1f} '
                 f'l{2.4*s:.1f} {hem*s-3*s:.1f} h{3.2*s:.1f} l0 {3*s:.1f} '
                 f'h{-(thick+5.6)*s:.1f} l0 {-3*s:.1f} h{3.2*s:.1f} z"/>')
    return "".join(o)

def head(x, s, top, turban=True, veil=False):
    o = [f'<circle cx="{x:.1f}" cy="{G-top*s:.1f}" r="{10*s:.1f}"/>']
    if turban:
        o.append(f'<path d="M{x-13.5*s:.1f} {G-(top+3)*s:.1f} '
                 f'q{3*s:.1f} {-15*s:.1f} {13.5*s:.1f} {-15*s:.1f} '
                 f'q{10.5*s:.1f} 0 {13.5*s:.1f} {15*s:.1f} '
                 f'q{-13.5*s:.1f} {-7*s:.1f} {-27*s:.1f} 0 z"/>')
        o.append(f'<path d="M{x+9*s:.1f} {G-(top+14)*s:.1f} l{11*s:.1f} {-9*s:.1f} '
                 f'l{2*s:.1f} {6*s:.1f} l{-11*s:.1f} {7*s:.1f} z"/>')
    if veil:
        o.append(f'<path d="M{x-11*s:.1f} {G-(top+4)*s:.1f} q{-13*s:.1f} {27*s:.1f} '
                 f'{-7*s:.1f} {54*s:.1f} l{11*s:.1f} {2*s:.1f} '
                 f'q{-5*s:.1f} {-29*s:.1f} {7*s:.1f} {-52*s:.1f} z"/>')
    return "".join(o)

def robe(x, s, sh, hem, hs=11, hh=20):
    return (f'<path d="M{x-hh*s:.1f} {G-hem*s:.1f} q{hh*s:.1f} {-7*s:.1f} {2*hh*s:.1f} 0 '
            f'l{-(hh-hs)*s:.1f} {-(sh-hem)*s:.1f} q{-hs*s:.1f} {-8*s:.1f} {-2*hs*s:.1f} 0 z"/>')

def person(x, s=1.0, kind="walk", delay=0.0, flip=False):
    f = -1 if flip else 1
    sh, hem, top = 126, 54, 140
    o = [legs(x, s, hem, delay), robe(x, s, sh, hem),
         head(x, s, top, turban=not (kind == "dance" and flip),
              veil=(kind == "dance" and flip))]
    A = G - (sh - 6) * s
    def arm(cls, d, dly=0.0):
        return f'<path class="{cls}" style="animation-delay:{dly:.2f}s" d="{d}"/>'
    if kind == "dance":
        for i, sg in enumerate((-1, 1)):
            o.append(arm("arm-up",
              f'M{x+sg*9*s:.1f} {A:.1f} q{sg*24*s:.1f} {4*s:.1f} {sg*29*s:.1f} {-46*s:.1f} '
              f'l{-sg*9*s:.1f} {-2*s:.1f} q{-sg*4*s:.1f} {36*s:.1f} {-sg*25*s:.1f} {33*s:.1f} z',
              delay - i * 0.3))
    elif kind == "dhol":
        o.append(f'<ellipse cx="{x+21*f*s:.1f}" cy="{G-70*s:.1f}" rx="{17*s:.1f}" ry="{22*s:.1f}"/>')
        o.append(f'<path d="M{x-3*s:.1f} {A-4*s:.1f} l{32*f*s:.1f} {-5*s:.1f} '
                 f'l{3*s:.1f} {10*s:.1f} l{-32*f*s:.1f} {5*s:.1f} z"/>')
        for i, sg in enumerate((1, -1)):
            o.append(arm("arm-beat",
              f'M{x+sg*9*s:.1f} {A:.1f} q{sg*19*s:.1f} {-3*s:.1f} {sg*25*s:.1f} {-19*s:.1f} '
              f'l{-sg*8*s:.1f} {-5*s:.1f} q{-sg*5*s:.1f} {13*s:.1f} {-sg*18*s:.1f} {17*s:.1f} z',
              delay - i * 0.25))
    elif kind == "trumpet":
        o.append(f'<path d="M{x+7*f*s:.1f} {A-10*s:.1f} l{42*f*s:.1f} {-31*s:.1f} '
                 f'q{6*f*s:.1f} {-3*s:.1f} {8*f*s:.1f} {10*s:.1f} l{-15*f*s:.1f} {5*s:.1f} '
                 f'l{-33*f*s:.1f} {19*s:.1f} z"/>')
        o.append(arm("arm", f'M{x+2*f*s:.1f} {A:.1f} q{17*f*s:.1f} {3*s:.1f} {23*f*s:.1f} {-15*s:.1f} '
                            f'l{-9*f*s:.1f} {-4*s:.1f} q{-4*f*s:.1f} {12*s:.1f} {-17*f*s:.1f} {11*s:.1f} z'))
    elif kind == "staff":
        o.append(f'<rect x="{x+16*f*s-1.7*s:.1f}" y="{G-178*s:.1f}" width="{3.4*s:.1f}" height="{178*s:.1f}"/>')
        o.append(f'<circle cx="{x+16*f*s:.1f}" cy="{G-182*s:.1f}" r="{6*s:.1f}"/>')
        o.append(arm("arm", f'M{x+2*f*s:.1f} {A:.1f} q{12*f*s:.1f} {2*s:.1f} {15*f*s:.1f} {-7*s:.1f} '
                            f'l{-8*f*s:.1f} {-4*s:.1f} q{-2*f*s:.1f} {6*s:.1f} {-10*f*s:.1f} {5*s:.1f} z'))
    else:
        o.append(arm("arm-swing", f'M{x-3*s:.1f} {A:.1f} l{8*s:.1f} {1*s:.1f} '
                                  f'l{-4*s:.1f} {42*s:.1f} l{-8*s:.1f} {-1*s:.1f} z', delay))
    return f'<g class="walker" style="animation-delay:{delay:.2f}s">' + "".join(o) + "</g>"

def chhatri(x, s=1.0, delay=0.0, flag=False, top_h=252, bearer=True):
    o, top, cx = [], G - top_h * s, x + 16 * s
    if bearer:
        o.append(person(x, s, "walk", delay))
    o.append(f'<rect x="{cx-1.8*s:.1f}" y="{top:.1f}" width="{3.6*s:.1f}" height="{(top_h-120)*s:.1f}"/>')
    o.append(f'<g class="brolly" style="animation-delay:{delay:.2f}s">')
    # Two shallow domes with a fringed rim. Kept wide and flat on purpose:
    # three tall tiers stack into a shape that reads as a pine tree.
    for w, h, dy in ((52, 13, 0), (34, 10, -24)):
        y0 = top + (dy + h) * s
        o.append(f'<path d="M{cx-w*s:.1f} {y0:.1f} '
                 f'C{cx-w*0.62*s:.1f} {y0-1.75*h*s:.1f} {cx+w*0.62*s:.1f} {y0-1.75*h*s:.1f} '
                 f'{cx+w*s:.1f} {y0:.1f} z"/>')
        for k in range(7):                                   # fringe along the rim
            fx = cx + (-w + 2.0 * w * k / 6.0) * s
            o.append(f'<circle cx="{fx:.1f}" cy="{y0+1.2*s:.1f}" r="{w*0.075*s:.1f}"/>')
    o.append(f'<rect x="{cx-1.3*s:.1f}" y="{top-34*s:.1f}" width="{2.6*s:.1f}" height="{12*s:.1f}"/>')
    o.append(f'<circle cx="{cx:.1f}" cy="{top-36*s:.1f}" r="{4.2*s:.1f}"/>')
    o.append("</g>")
    if flag:
        o.append(f'<g class="flag" style="animation-delay:{delay:.2f}s">'
                 f'<path d="M{cx:.1f} {top-33*s:.1f} q{20*s:.1f} {7*s:.1f} {33*s:.1f} {-5*s:.1f} '
                 f'l0 {18*s:.1f} q{-13*s:.1f} {11*s:.1f} {-33*s:.1f} {5*s:.1f} z"/></g>')
    return "".join(o)

def quad_legs(X, Y, top, length, s, delay, xs):
    o = []
    for i, lx in enumerate(xs):
        cls = "leg-a" if i in (0, 3) else "leg-b"
        o.append(f'<path class="{cls}" style="animation-delay:{delay - i*0.22:.2f}s" '
                 f'd="M{X(lx)-3.8*s:.1f} {Y(top):.1f} h{7.6*s:.1f} l{2.6*s:.1f} {length*s-4*s:.1f} '
                 f'h{3*s:.1f} l0 {4*s:.1f} h{-13.2*s:.1f} l0 {-4*s:.1f} h{3*s:.1f} z"/>')
    return "".join(o)

def mare(x, s=1.0, delay=0.10):
    X = lambda v: x + v * s
    Y = lambda v: G - v * s
    body = (f'M{X(6):.1f} {Y(112):.1f} '
            f'C{X(10):.1f} {Y(128):.1f} {X(34):.1f} {Y(134):.1f} {X(58):.1f} {Y(132):.1f} '
            f'C{X(76):.1f} {Y(131):.1f} {X(92):.1f} {Y(130):.1f} {X(104):.1f} {Y(126):.1f} '
            f'C{X(112):.1f} {Y(140):.1f} {X(124):.1f} {Y(152):.1f} {X(134):.1f} {Y(158):.1f} '
            f'C{X(142):.1f} {Y(163):.1f} {X(150):.1f} {Y(160):.1f} {X(150):.1f} {Y(152):.1f} '
            f'C{X(150):.1f} {Y(146):.1f} {X(146):.1f} {Y(142):.1f} {X(141):.1f} {Y(137):.1f} '
            f'L{X(149):.1f} {Y(131):.1f} '
            f'C{X(153):.1f} {Y(127):.1f} {X(147):.1f} {Y(122):.1f} {X(143):.1f} {Y(127):.1f} '
            f'L{X(133):.1f} {Y(135):.1f} '
            f'C{X(125):.1f} {Y(129):.1f} {X(117):.1f} {Y(118):.1f} {X(112):.1f} {Y(108):.1f} '
            f'C{X(105):.1f} {Y(94):.1f} {X(86):.1f} {Y(90):.1f} {X(58):.1f} {Y(92):.1f} '
            f'C{X(28):.1f} {Y(94):.1f} {X(4):.1f} {Y(98):.1f} {X(6):.1f} {Y(112):.1f} z')
    o = [f'<path d="{body}"/>',
         f'<path d="M{X(140):.1f} {Y(160):.1f} l{1*s:.1f} {-10*s:.1f} l{7*s:.1f} {8*s:.1f} z"/>',
         f'<path d="M{X(103):.1f} {Y(127):.1f} '
         f'C{X(114):.1f} {Y(142):.1f} {X(126):.1f} {Y(152):.1f} {X(136):.1f} {Y(157):.1f} '
         f'L{X(130):.1f} {Y(164):.1f} '
         f'C{X(117):.1f} {Y(157):.1f} {X(104):.1f} {Y(144):.1f} {X(96):.1f} {Y(131):.1f} z"/>',
         # tail: relative offsets are in screen coordinates, so +y hangs down
         f'<path d="M{X(6):.1f} {Y(124):.1f} q{-16*s:.1f} {8*s:.1f} {-19*s:.1f} {46*s:.1f} '
         f'l{11*s:.1f} {2*s:.1f} q{2*s:.1f} {-31*s:.1f} {13*s:.1f} {-40*s:.1f} z"/>',
         quad_legs(X, Y, 94, 90, s, delay, (12, 30, 74, 92)),
         f'<rect x="{X(28):.1f}" y="{Y(136):.1f}" width="{46*s:.1f}" height="{11*s:.1f}" rx="{4*s:.1f}"/>']
    rx = X(50)
    o.append(f'<g class="rider" style="animation-delay:{delay:.2f}s">'
             + robe(rx, s, 184, 140, 11, 15) + head(rx, s, 198)
             + f'<path d="M{rx+6*s:.1f} {Y(168):.1f} l{24*s:.1f} {12*s:.1f} '
               f'l{-5*s:.1f} {9*s:.1f} l{-24*s:.1f} {-12*s:.1f} z"/></g>')
    o.append(chhatri(X(96), s * 0.9, delay + 0.2, top_h=258, bearer=False))
    return "".join(o)

def camel(x, s=1.0, delay=0.25):
    X = lambda v: x + v * s
    Y = lambda v: G - v * s
    body = (f'M{X(6):.1f} {Y(150):.1f} '
            f'C{X(10):.1f} {Y(166):.1f} {X(34):.1f} {Y(172):.1f} {X(56):.1f} {Y(170):.1f} '
            f'C{X(62):.1f} {Y(192):.1f} {X(78):.1f} {Y(200):.1f} {X(94):.1f} {Y(190):.1f} '
            f'C{X(104):.1f} {Y(184):.1f} {X(108):.1f} {Y(174):.1f} {X(110):.1f} {Y(166):.1f} '
            f'C{X(118):.1f} {Y(182):.1f} {X(130):.1f} {Y(198):.1f} {X(140):.1f} {Y(206):.1f} '
            f'C{X(150):.1f} {Y(214):.1f} {X(160):.1f} {Y(210):.1f} {X(160):.1f} {Y(201):.1f} '
            f'C{X(160):.1f} {Y(193):.1f} {X(154):.1f} {Y(188):.1f} {X(148):.1f} {Y(182):.1f} '
            f'L{X(156):.1f} {Y(174):.1f} C{X(159):.1f} {Y(169):.1f} {X(153):.1f} {Y(165):.1f} '
            f'{X(149):.1f} {Y(170):.1f} L{X(139):.1f} {Y(180):.1f} '
            f'C{X(130):.1f} {Y(172):.1f} {X(122):.1f} {Y(158):.1f} {X(118):.1f} {Y(146):.1f} '
            f'C{X(112):.1f} {Y(130):.1f} {X(88):.1f} {Y(126):.1f} {X(58):.1f} {Y(128):.1f} '
            f'C{X(28):.1f} {Y(130):.1f} {X(4):.1f} {Y(134):.1f} {X(6):.1f} {Y(150):.1f} z')
    o = [f'<path d="{body}"/>',
         f'<path d="M{X(146):.1f} {Y(208):.1f} l{1*s:.1f} {-9*s:.1f} l{7*s:.1f} {7*s:.1f} z"/>',
         f'<path d="M{X(4):.1f} {Y(154):.1f} q{-12*s:.1f} {14*s:.1f} {-7*s:.1f} {34*s:.1f} '
         f'l{9*s:.1f} {-1*s:.1f} q{-4*s:.1f} {-18*s:.1f} {6*s:.1f} {-29*s:.1f} z"/>',
         quad_legs(X, Y, 132, 132, s, delay, (14, 32, 86, 104)),
         f'<path d="M{X(22):.1f} {Y(160):.1f} q{32*s:.1f} {-12*s:.1f} {64*s:.1f} {4*s:.1f} '
         f'l{-6*s:.1f} {16*s:.1f} q{-26*s:.1f} {-14*s:.1f} {-54*s:.1f} {-4*s:.1f} z" opacity=".9"/>']
    rx = X(60)
    o.append(f'<g class="rider" style="animation-delay:{delay:.2f}s">'
             + robe(rx, s * .95, 232, 190, 10, 14) + head(rx, s * .95, 246) + '</g>')
    return "".join(o)

# ---------------------------------------------------------------- the parade
P.append(person(70,  0.86, "staff",   0.00))
P.append(mare(132,   1.00, 0.10))
P.append(person(390, 0.84, "staff",   0.50))
P.append(person(452, 0.90, "trumpet", 0.20))
P.append(person(522, 0.86, "trumpet", 0.70))
P.append(person(606, 0.94, "dhol",    0.35))
P.append(person(692, 0.88, "dhol",    0.90))
P.append(person(762, 0.84, "walk",    0.15))
for i in range(6):
    P.append(person(838 + i * 63, 0.80 + (i % 3) * 0.06, "dance",
                    i * 0.33, flip=(i % 2 == 1)))
P.append(person(1236, 0.86, "walk", 0.40))
P.append(chhatri(1310, 0.92, 0.00, flag=True))
P.append(chhatri(1392, 1.00, 0.45))
P.append(chhatri(1478, 0.94, 0.90, flag=True))
P.append(person(1560, 0.84, "walk", 0.60))
P.append(camel(1636,  0.92, 0.25))

W = 1830
svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} 352"
     width="{W}" height="352" role="img"
     aria-label="A wedding baraat procession: the groom on a mare under a ceremonial umbrella, shehnai players, dhol drummers, dancers and a camel">
<style>
  .parade path,.parade circle,.parade ellipse,.parade rect{{fill:{INK}}}
  .leg-a,.leg-b,.arm-swing,.arm-beat,.arm-up{{transform-box:fill-box;transform-origin:50% 5%}}
  .leg-a{{animation:step .92s ease-in-out infinite}}
  .leg-b{{animation:step .92s ease-in-out infinite reverse}}
  .arm-swing{{animation:step .92s ease-in-out infinite reverse}}
  .arm-beat{{animation:beat .46s ease-in-out infinite}}
  .arm-up{{animation:wave 1.1s ease-in-out infinite}}
  .walker,.rider{{animation:bob .92s ease-in-out infinite}}
  .brolly{{transform-box:fill-box;transform-origin:50% 92%;animation:sway 2.6s ease-in-out infinite}}
  .flag{{transform-box:fill-box;transform-origin:0% 50%;animation:flap 1.3s ease-in-out infinite}}
  @keyframes step{{0%,100%{{transform:rotate(10deg)}}50%{{transform:rotate(-10deg)}}}}
  @keyframes beat{{0%,100%{{transform:rotate(-6deg)}}50%{{transform:rotate(15deg)}}}}
  @keyframes wave{{0%,100%{{transform:rotate(-9deg)}}50%{{transform:rotate(11deg)}}}}
  @keyframes bob{{0%,100%{{transform:translateY(0)}}50%{{transform:translateY(-3.5px)}}}}
  @keyframes sway{{0%,100%{{transform:rotate(-3.5deg)}}50%{{transform:rotate(3.5deg)}}}}
  @keyframes flap{{0%,100%{{transform:skewY(-5deg) scaleX(.94)}}50%{{transform:skewY(6deg) scaleX(1)}}}}
  @media (prefers-reduced-motion:reduce){{
    .leg-a,.leg-b,.arm-swing,.arm-beat,.arm-up,.walker,.rider,.brolly,.flag{{animation:none}}
  }}
</style>
<g class="parade">{"".join(P)}</g>
</svg>'''
io.open(sys.argv[1], 'w', encoding='utf-8', newline='').write(svg)
print('ok %d KB' % (len(svg) // 1024))
