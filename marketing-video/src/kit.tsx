import React from "react";
import { AbsoluteFill, Easing, interpolate, staticFile, continueRender, delayRender, useCurrentFrame } from "remotion";

// Drawn-app kit for the product videos. Same look as the live hero demo on the home page:
// white app window, light sidebar, green accent, Geist type. Design space is 1280x720; render with --scale=1.5.

export const C = {
  canvas: "#eef3f0", surface: "#ffffff", s2: "#f6f8f7", s3: "#eef3f0", line: "#e1e7e3", line2: "#c8d2cc",
  ink: "#0c1a14", ink2: "#55665e", text: "#24332c", acc: "#0e6b4a", accSoft: "#e1f1e9", ok: "#127a4f", okSoft: "#dff3e8",
  warn: "#8a5200", warnSoft: "#fff4de", late: "#b03a15", lateSoft: "#fdede6", lateSolid: "#d9541f", blue: "#33456e", blueSoft: "#e7ecf8",
  dark: "#0c1a14",
};
export const SANS = "Geist, ui-sans-serif, system-ui, sans-serif";
export const MONO = "GeistMono, ui-monospace, monospace";

const fontHandle = typeof window !== "undefined" ? delayRender("fonts") : 0;
if (typeof window !== "undefined") {
  const faces = [new FontFace("Geist", `url(${staticFile("fonts/geist.woff2")})`, { weight: "100 900" }), new FontFace("GeistMono", `url(${staticFile("fonts/geist-mono.woff2")})`, { weight: "100 900" })];
  Promise.all(faces.map((f) => f.load())).then((loaded) => { loaded.forEach((f) => document.fonts.add(f)); continueRender(fontHandle); }).catch(() => continueRender(fontHandle));
}

const clamp = { extrapolateLeft: "clamp", extrapolateRight: "clamp" } as const;
export const ease = Easing.bezier(0.16, 1, 0.3, 1);
export const p = (f: number, a: number, b: number) => interpolate(f, [a, b], [0, 1], { ...clamp, easing: ease });
export const typed = (f: number, at: number, s: string, cps = 22) => s.slice(0, Math.max(0, Math.floor(((f - at) / 30) * cps)));
export const vis = (f: number, at?: number, until?: number) => (at === undefined || f >= at) && (until === undefined || f < until);
export const fadeIn = (f: number, at?: number): React.CSSProperties => (at === undefined ? {} : { opacity: p(f, at, at + 12), translate: `0px ${(1 - p(f, at, at + 12)) * 8}px` });

// ---------------------------------------------------------------- small parts
export type Tone = "new" | "due" | "late" | "ok" | "hot" | "warm" | "cold" | "plain" | "acc";
const TONES: Record<Tone, [string, string]> = {
  new: [C.blueSoft, C.blue], due: [C.warnSoft, C.warn], late: [C.lateSoft, C.late], ok: [C.okSoft, C.ok], hot: [C.lateSoft, C.late],
  warm: [C.warnSoft, C.warn], cold: ["#e6eef6", "#35597a"], plain: [C.s3, C.text], acc: [C.accSoft, C.acc],
};
export const Pill: React.FC<{ t: string; tone?: Tone; style?: React.CSSProperties }> = ({ t, tone = "plain", style }) => (
  <span style={{ display: "inline-flex", alignItems: "center", height: 20, padding: "0 8px", borderRadius: 99, background: TONES[tone][0], color: TONES[tone][1], fontSize: 11, fontWeight: 600, whiteSpace: "nowrap", ...style }}>{t}</span>
);
const AV = [[C.accSoft, "#0a5a3d"], [C.blueSoft, C.blue], ["#f6eadb", "#7a4f12"], ["#ece6f6", "#4f3a7a"]];
export const Av: React.FC<{ n: string; i?: number; size?: number }> = ({ n, i = 0, size = 30 }) => {
  const ini = n.split(" ").map((w) => w[0]).join("").slice(0, 2).toUpperCase();
  const [bg, fg] = AV[i % 4];
  return <span style={{ display: "inline-grid", placeItems: "center", width: size, height: size, borderRadius: "50%", background: bg, color: fg, fontSize: size * 0.36, fontWeight: 700, flex: "none" }}>{ini}</span>;
};
export const Temp: React.FC<{ t: "Hot" | "Warm" | "Cold" }> = ({ t }) => (
  <span style={{ display: "inline-flex", alignItems: "center", gap: 6, fontSize: 12, color: C.text }}><i style={{ width: 8, height: 8, borderRadius: "50%", background: t === "Hot" ? C.lateSolid : t === "Warm" ? "#d18a00" : "#7aa0c4" }} />{t}</span>
);
export const Btn: React.FC<{ t: string; ghost?: boolean; press?: boolean; style?: React.CSSProperties }> = ({ t, ghost, press, style }) => (
  <span style={{ display: "inline-flex", alignItems: "center", justifyContent: "center", height: 34, padding: "0 14px", borderRadius: 8, background: ghost ? "#fff" : C.acc, color: ghost ? C.ink : "#fff", border: ghost ? `1px solid ${C.line2}` : "none", fontSize: 13, fontWeight: 600, transform: press ? "scale(0.95)" : "none", boxShadow: press ? "0 0 0 4px rgba(14,107,74,.2)" : "none", whiteSpace: "nowrap", ...style }}>{t}</span>
);
export const H: React.FC<{ t: string; sub?: string; right?: React.ReactNode }> = ({ t, sub, right }) => (
  <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", padding: "20px 24px 14px" }}>
    <div><div style={{ fontSize: 20, fontWeight: 600, color: C.ink, letterSpacing: "-0.01em" }}>{t}</div>{sub ? <div style={{ fontSize: 12.5, color: C.ink2, marginTop: 2 }}>{sub}</div> : null}</div>
    {right}
  </div>
);
export const Label: React.FC<{ t: string }> = ({ t }) => <div style={{ fontSize: 10.5, fontWeight: 700, letterSpacing: "0.07em", textTransform: "uppercase", color: C.ink2 }}>{t}</div>;

// ---------------------------------------------------------------- cursor
export type CursorKey = [number, number, number, boolean?]; // frame, x, y, click
export const Cursor: React.FC<{ keys: CursorKey[]; f: number }> = ({ keys, f }) => {
  if (!keys.length) return null;
  let x = keys[0][1], y = keys[0][2];
  for (let i = 1; i < keys.length; i++) {
    const [fa, xa, ya] = keys[i - 1];
    const [fb, xb, yb] = keys[i];
    if (f >= fa) { const t = p(f, fa + (fb - fa) * 0.15, fb); x = xa + (xb - xa) * t; y = ya + (yb - ya) * t; }
  }
  const click = keys.find((k) => k[3] && f >= k[0] && f < k[0] + 12);
  const op = p(f, keys[0][0] - 8, keys[0][0] + 4);
  return (
    <div style={{ position: "absolute", left: x, top: y, zIndex: 50, opacity: op, pointerEvents: "none" }}>
      {click ? <span style={{ position: "absolute", left: -14, top: -14, width: 28, height: 28, borderRadius: "50%", border: `2px solid ${C.acc}`, opacity: 1 - (f - click[0]) / 12, transform: `scale(${0.6 + (f - click[0]) / 14})` }} /> : null}
      <svg width="22" height="22" viewBox="0 0 24 24" style={{ filter: "drop-shadow(0 2px 3px rgba(0,0,0,.3))" }}><path d="M4 2l15 9-6.5 1.6L9.3 19z" fill={C.ink} stroke="#fff" strokeWidth="1.5" strokeLinejoin="round" /></svg>
    </div>
  );
};
export const pressed = (f: number, at?: number) => at !== undefined && f >= at && f < at + 8;

// ---------------------------------------------------------------- sidebar icons
const ICONS: Record<string, string> = {
  leads: "M4 6h16M4 12h16M4 18h10",
  inbox: "M3 13l3-8h12l3 8v6H3zM3 13h5l1.5 2.5h5L16 13h5",
  contacts: "M9 11.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM3 20c.8-3.5 3.2-5.5 6-5.5s5.2 2 6 5.5M16 4.5a3.5 3.5 0 0 1 0 7M21 20c-.5-2.4-1.8-4.1-3.5-5",
  deals: "M3 4h5v16H3zM10 4h5v11h-5zM17 4h4v7h-4z",
  tasks: "M12 21a8 8 0 1 0 0-16 8 8 0 0 0 0 16zM12 9v4l2.5 2M9 2h6",
  reports: "M4 19V9M10 19V5M16 19v-7M22 19H2",
  sources: "M12 3v12M7 10l5 5 5-5M4 21h16",
  settings: "M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z",
};
export type Nav = keyof typeof ICONS;
const NAV: Nav[] = ["leads", "inbox", "contacts", "deals", "tasks", "reports", "sources", "settings"];

// ---------------------------------------------------------------- window
export const WIN = { x: 40, y: 26, w: 1200, h: 566, bar: 38, side: 60 };
export const CONTENT = { x: WIN.x + WIN.side, y: WIN.y + WIN.bar, w: WIN.w - WIN.side, h: WIN.h - WIN.bar };

export const Window: React.FC<{ url: string; nav?: Nav; site?: boolean; children: React.ReactNode }> = ({ url, nav, site, children }) => (
  <div style={{ position: "absolute", left: WIN.x, top: WIN.y, width: WIN.w, height: WIN.h, background: "#fff", border: `1px solid ${C.line}`, borderRadius: 16, overflow: "hidden", boxShadow: "0 1px 2px rgba(12,26,20,.06), 0 30px 60px -24px rgba(12,26,20,.28)" }}>
    <div style={{ height: WIN.bar, display: "flex", alignItems: "center", gap: 7, padding: "0 16px", background: C.s2, borderBottom: `1px solid ${C.line}` }}>
      {[0, 1, 2].map((i) => <i key={i} style={{ width: 11, height: 11, borderRadius: "50%", background: C.line2 }} />)}
      <span style={{ margin: "0 auto", padding: "3px 22px", background: "#fff", border: `1px solid ${C.line}`, borderRadius: 99, fontFamily: MONO, fontSize: 12, color: C.ink2 }}>{url}</span>
      <span style={{ width: 47 }} />
    </div>
    <div style={{ position: "absolute", top: WIN.bar, left: 0, right: 0, bottom: 0, display: "flex" }}>
      {site ? null : (
        <nav style={{ width: WIN.side, flex: "none", display: "flex", flexDirection: "column", alignItems: "center", gap: 7, paddingTop: 14, background: "#fbfcfb", borderRight: `1px solid ${C.line}` }}>
          <b style={{ fontSize: 22, fontWeight: 700, color: C.ink, letterSpacing: "-0.04em", marginBottom: 8 }}>h<span style={{ color: C.lateSolid }}>.</span></b>
          {NAV.map((k) => (
            <span key={k} style={{ display: "grid", placeItems: "center", width: 36, height: 36, borderRadius: 9, background: k === nav ? C.accSoft : "transparent", color: k === nav ? C.acc : C.ink2 }}>
              <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round"><path d={ICONS[k]} /></svg>
            </span>
          ))}
        </nav>
      )}
      <div style={{ position: "relative", flex: 1, overflow: "hidden" }}>{children}</div>
    </div>
  </div>
);

// ---------------------------------------------------------------- caption
export const Caption: React.FC<{ n: number; total: number; journey: string; title: string; text: string; f: number }> = ({ n, total, journey, title, text, f }) => {
  const a = p(f, 4, 20);
  const b = p(f, 10, 28);
  return (
    <div style={{ position: "absolute", left: 40, right: 40, top: 606, height: 92, display: "flex", alignItems: "center", gap: 22 }}>
      <span style={{ flex: "none", display: "grid", placeItems: "center", width: 46, height: 46, borderRadius: 12, background: C.acc, color: "#fff", fontFamily: MONO, fontSize: 17, fontWeight: 600, opacity: a }}>{n}</span>
      <div style={{ minWidth: 0 }}>
        <div style={{ fontSize: 12, fontWeight: 600, letterSpacing: "0.07em", textTransform: "uppercase", color: C.acc, opacity: a }}>{journey} · {n} of {total}</div>
        <div style={{ fontSize: 25, fontWeight: 600, color: C.ink, letterSpacing: "-0.02em", marginTop: 2, opacity: a, translate: `0px ${(1 - a) * 10}px` }}>{title}</div>
        <div style={{ fontSize: 15.5, color: C.ink2, marginTop: 3, opacity: b }}>{text}</div>
      </div>
    </div>
  );
};

export const Stage: React.FC<{ children: React.ReactNode }> = ({ children }) => (
  <AbsoluteFill style={{ background: C.canvas, fontFamily: SANS, color: C.text }}>
    <div style={{ position: "absolute", left: 0, top: 0, width: 1280, height: 720, transformOrigin: "0 0", transform: "scale(var(--k, 1))" }}>{children}</div>
  </AbsoluteFill>
);

export const useF = () => useCurrentFrame();
