import React from "react";
import { C, MONO, Pill, Av, Temp, Btn, H, Label, Cursor, CursorKey, pressed, p, typed, vis, fadeIn, Tone } from "./kit";

// Scene kinds. Each one fills the app content area (1140 x 528). Frames are local to the scene.
// "at" = frame an element appears, "until" = frame it goes. Cursor keys are in content coordinates.

type At = { at?: number; until?: number };
export type PillD = { t: string; tone?: Tone } & At;
export type Row = { n: string; msg?: string; meta?: string; pills?: PillD[]; temp?: "Hot" | "Warm" | "Cold"; when?: string; hl?: number; i?: number } & At;
export type Modal = { title: string; text: string; at: number; tone?: "ok" | "dark" };

export type Scene =
  | { kind: "list"; h: string; sub?: string; btn?: string; chips?: { t: string; on?: number }[]; cols?: string[]; rows: Row[]; toast?: { title: string; text: string } & At }
  | { kind: "form"; h: string; sub?: string; fields: { l: string; v: string; at?: number; select?: boolean; check?: boolean }[]; btn: string; press?: number; aside?: Aside; modal?: Modal }
  | { kind: "detail"; who: { n: string; sub: string }; chips?: PillD[]; owner?: { n: string; why: string; at?: number; to?: { n: string; why: string; at: number } }; clock?: { label: string; from: number; rule: string; start?: number; late?: string; rate?: number }; log?: ({ t: string; time: string; tone?: "late" | "ok" } & At)[]; msg?: string; boxes?: Aside[]; btn?: { t: string; press?: number } }
  | { kind: "rules"; h: string; sub?: string; rows: ({ a: string; b?: string; v?: string; to?: string; change?: number; toggle?: boolean; on?: boolean } & At)[]; btn?: string; press?: number; modal?: Modal }
  | { kind: "code"; h: string; sub?: string; side?: { n: string; s: string; on?: boolean }[]; title: string; lines: string[]; btn: string; done: string; press?: number; reply?: ({ t: string; tone?: "ok" | "plain" } & At)[] }
  | { kind: "chat"; lead: { n: string; sub: string }; channel: "Email" | "WhatsApp"; msgs: ({ me?: boolean; t: string; meta: string } & At)[]; chips?: ({ t: string } & At)[]; compose?: { t: string; at: number; send: number; meta: string } }
  | { kind: "table"; h: string; sub?: string; btn?: string; press?: number; banner?: { t: string; tone: Tone } & At; cols: string[]; widths: number[]; rows: ({ c: (string | PillD)[] } & At)[]; modal?: Modal }
  | { kind: "board"; cols: { n: string; v: string; cards: { t: string; s: string; v: string; flag?: PillD }[] }[]; move?: { from: number; to: number; card: number; at: number } }
  | { kind: "stats"; h: string; sub?: string; kpis: { l: string; v: number; fmt?: string; tone?: Tone }[]; bars?: { title: string; items: { l: string; v: number; t?: string }[] }; list?: { title: string; items: { l: string; r: PillD }[] } }
  | { kind: "site"; fields: { l: string; v: string; at: number; area?: boolean; check?: boolean }[]; press: number; thanks: number }
  | { kind: "book"; days: string[]; slots: string[][]; pick: [number, number]; press: number; confirm: number };

type Aside = { title: string; lines: ({ t: string; tone?: Tone; b?: string } & At)[]; big?: { v: string; at?: number; to?: string; change?: number; tone?: Tone } };

const Card: React.FC<{ style?: React.CSSProperties; children: React.ReactNode }> = ({ style, children }) => (
  <div style={{ border: `1px solid ${C.line}`, borderRadius: 12, background: "#fff", ...style }}>{children}</div>
);

const ModalView: React.FC<{ m?: Modal; f: number }> = ({ m, f }) => {
  if (!m || f < m.at) return null;
  const a = p(f, m.at, m.at + 12);
  return (
    <div style={{ position: "absolute", inset: 0, background: `rgba(12,26,20,${0.28 * a})`, display: "grid", placeItems: "center", zIndex: 40 }}>
      <div style={{ width: 420, padding: "26px 28px", borderRadius: 16, background: "#fff", boxShadow: "0 30px 60px -20px rgba(0,0,0,.4)", opacity: a, transform: `scale(${0.94 + 0.06 * a})`, textAlign: "center" }}>
        <span style={{ display: "inline-grid", placeItems: "center", width: 44, height: 44, borderRadius: "50%", background: C.okSoft, color: C.ok, fontSize: 22, fontWeight: 700 }}>✓</span>
        <div style={{ fontSize: 18, fontWeight: 600, color: C.ink, marginTop: 12 }}>{m.title}</div>
        <div style={{ fontSize: 13.5, color: C.ink2, marginTop: 6, lineHeight: 1.45 }}>{m.text}</div>
      </div>
    </div>
  );
};

const AsideView: React.FC<{ a: Aside; f: number; style?: React.CSSProperties }> = ({ a, f, style }) => (
  <Card style={{ padding: "16px 18px", ...style }}>
    <Label t={a.title} />
    {a.big && vis(f, a.big.at) ? (
      <div style={{ fontFamily: MONO, fontSize: 34, fontWeight: 600, color: a.big.tone === "hot" ? C.late : C.ink, marginTop: 6, ...fadeIn(f, a.big.at) }}>
        {a.big.change !== undefined && f >= a.big.change ? a.big.to : a.big.v}
      </div>
    ) : null}
    <div style={{ display: "grid", gap: 7, marginTop: 10 }}>
      {a.lines.filter((l) => vis(f, l.at, l.until)).map((l, i) => (
        <div key={i} style={{ display: "flex", justifyContent: "space-between", gap: 10, fontSize: 13, color: C.text, ...fadeIn(f, l.at) }}>
          <span>{l.t}</span>{l.b ? <Pill t={l.b} tone={l.tone ?? "plain"} /> : null}
        </div>
      ))}
    </div>
  </Card>
);

const Field: React.FC<{ l: string; v: string; f: number; at?: number; select?: boolean; check?: boolean; area?: boolean; w?: number }> = ({ l, v, f, at, select, check, area, w = 480 }) => {
  const shown = at === undefined ? v : select ? (f >= at ? v : "") : typed(f, at, v);
  const focus = at !== undefined && f >= at && f < at + (v.length / 22) * 30 + 10;
  if (check)
    return (
      <div style={{ display: "flex", alignItems: "center", gap: 9, fontSize: 13, color: C.text, width: w }}>
        <span style={{ width: 18, height: 18, borderRadius: 5, border: `1.5px solid ${shown || at === undefined ? C.acc : C.line2}`, background: at === undefined || f >= at ? C.acc : "#fff", color: "#fff", display: "grid", placeItems: "center", fontSize: 12 }}>{at === undefined || f >= at ? "✓" : ""}</span>{l}
      </div>
    );
  return (
    <div style={{ width: w }}>
      <div style={{ fontSize: 12.5, fontWeight: 600, color: C.ink, marginBottom: 5 }}>{l}</div>
      <div style={{ minHeight: area ? 62 : 36, padding: "8px 11px", border: `1px solid ${focus ? C.acc : "#8a968f"}`, boxShadow: focus ? "0 0 0 3px rgba(14,107,74,.18)" : "none", borderRadius: 8, fontSize: 13.5, color: C.ink, display: "flex", alignItems: area ? "flex-start" : "center", justifyContent: "space-between", background: "#fff" }}>
        <span>{shown}{focus && !select ? <span style={{ borderRight: `1.5px solid ${C.ink}`, marginLeft: 1 }} /> : null}</span>{select ? <span style={{ color: C.ink2 }}>▾</span> : null}
      </div>
    </div>
  );
};

// ---------------------------------------------------------------- kinds
const List: React.FC<{ s: Extract<Scene, { kind: "list" }>; f: number }> = ({ s, f }) => {
  const cols = s.cols ?? ["Lead and message", "Temp.", "Received"];
  const rows = s.rows.filter((r) => vis(f, r.at, r.until));
  return (
    <>
      <H t={s.h} sub={s.sub} right={s.btn ? <Btn t={s.btn} /> : undefined} />
      {s.chips ? (
        <div style={{ display: "flex", gap: 8, padding: "0 24px 12px" }}>
          {s.chips.map((c, i) => { const on = c.on !== undefined && f >= c.on; return <span key={i} style={{ height: 28, padding: "0 12px", display: "inline-flex", alignItems: "center", borderRadius: 99, border: `1px solid ${on ? C.acc : C.line2}`, background: on ? C.accSoft : "#fff", color: on ? C.acc : C.text, fontSize: 12.5, fontWeight: 600 }}>{c.t}</span>; })}
        </div>
      ) : null}
      <div style={{ display: "grid", gridTemplateColumns: "1fr 90px 90px", padding: "8px 24px 8px 70px", background: C.s2, borderBlock: `1px solid ${C.line}`, fontSize: 10.5, fontWeight: 700, letterSpacing: "0.07em", textTransform: "uppercase", color: C.ink2 }}>
        {cols.map((c) => <span key={c}>{c}</span>)}
      </div>
      {rows.map((r, i) => {
        const hl = r.hl !== undefined && f >= r.hl;
        const a = r.at === undefined ? 1 : p(f, r.at, r.at + 14);
        return (
          <div key={r.n + i} style={{ display: "grid", gridTemplateColumns: "34px 1fr 90px 90px", gap: 12, alignItems: "center", padding: "11px 24px", borderBottom: `1px solid #eef2ef`, background: hl ? "#f2f9f5" : "#fff", boxShadow: hl ? `inset 3px 0 0 ${C.acc}` : "none", opacity: a, transform: `translateY(${(1 - a) * -14}px)` }}>
            <Av n={r.n} i={r.i ?? i} />
            <div style={{ minWidth: 0 }}>
              <div style={{ display: "flex", alignItems: "center", gap: 6, fontSize: 13.5, fontWeight: 600, color: C.ink }}>{r.n}{(r.pills ?? []).filter((x) => vis(f, x.at, x.until)).map((x) => <Pill key={x.t} t={x.t} tone={x.tone} />)}</div>
              {r.msg ? <div style={{ fontSize: 12.5, color: C.text, whiteSpace: "nowrap", overflow: "hidden", textOverflow: "ellipsis", marginTop: 1 }}>{r.msg}</div> : null}
              {r.meta ? <div style={{ fontSize: 11.5, color: C.ink2, marginTop: 1 }}>{r.meta}</div> : null}
            </div>
            <span>{r.temp ? <Temp t={r.temp} /> : null}</span>
            <span style={{ fontSize: 12, color: C.ink2 }}>{r.when}</span>
          </div>
        );
      })}
      {s.toast && vis(f, s.toast.at, s.toast.until) ? (
        <div style={{ position: "absolute", right: 22, bottom: 22, width: 300, padding: "13px 15px", background: C.dark, color: "#cfdbd5", borderRadius: 12, fontSize: 12.5, display: "flex", gap: 10, boxShadow: "0 18px 40px -12px rgba(0,0,0,.45)", ...fadeIn(f, s.toast.at) }}>
          <i style={{ flex: "none", width: 9, height: 9, marginTop: 4, borderRadius: "50%", background: C.lateSolid, boxShadow: "0 0 0 4px rgba(217,84,31,.25)" }} />
          <div><b style={{ display: "block", color: "#fff", fontSize: 13.5 }}>{s.toast.title}</b>{s.toast.text}</div>
        </div>
      ) : null}
    </>
  );
};

const Form: React.FC<{ s: Extract<Scene, { kind: "form" }>; f: number }> = ({ s, f }) => (
  <>
    <H t={s.h} sub={s.sub} />
    <div style={{ display: "flex", gap: 28, padding: "4px 24px" }}>
      <div style={{ display: "grid", gap: 13, alignContent: "start" }}>
        {s.fields.map((x) => <Field key={x.l} {...x} f={f} />)}
        <div style={{ marginTop: 4 }}><Btn t={s.btn} press={pressed(f, s.press)} /></div>
      </div>
      {s.aside ? <AsideView a={s.aside} f={f} style={{ width: 540, alignSelf: "start" }} /> : null}
    </div>
    <ModalView m={s.modal} f={f} />
  </>
);

const Detail: React.FC<{ s: Extract<Scene, { kind: "detail" }>; f: number }> = ({ s, f }) => {
  const o = s.owner && s.owner.to && f >= s.owner.to.at ? s.owner.to : s.owner;
  let clock = "";
  let late = false;
  if (s.clock) {
    const left = Math.max(0, s.clock.from - Math.max(0, (f - (s.clock.start ?? 0)) / 30) * (s.clock.rate ?? 1));
    late = left <= 0;
    clock = `${Math.floor(left / 60)}:${String(Math.floor(left % 60)).padStart(2, "0")}`;
  }
  return (
    <div style={{ display: "flex", height: "100%" }}>
      <div style={{ width: 560, padding: "20px 24px", display: "grid", gap: 14, alignContent: "start", borderRight: `1px solid ${C.line}` }}>
        <div style={{ display: "flex", alignItems: "center", gap: 12 }}><Av n={s.who.n} size={44} /><div><div style={{ fontSize: 18, fontWeight: 600, color: C.ink }}>{s.who.n}</div><div style={{ fontSize: 12.5, color: C.ink2 }}>{s.who.sub}</div></div></div>
        {s.chips ? <div style={{ display: "flex", gap: 6, flexWrap: "wrap" }}>{s.chips.filter((x) => vis(f, x.at, x.until)).map((x) => <Pill key={x.t} t={x.t} tone={x.tone} style={fadeIn(f, x.at)} />)}</div> : null}
        {s.msg ? <div style={{ padding: "12px 14px", borderRadius: 10, background: C.s2, fontSize: 13.5, lineHeight: 1.45, color: C.ink }}>{s.msg}</div> : null}
        {o && vis(f, s.owner?.at) ? (
          <Card style={{ display: "flex", alignItems: "center", gap: 11, padding: "11px 13px" }} key={o.n}>
            <Av n={o.n} i={2} size={32} /><div style={fadeIn(f, (o as { at?: number }).at)}><Label t="Owner" /><div style={{ fontSize: 14, fontWeight: 600, color: C.ink }}>{o.n}</div><div style={{ fontSize: 12, color: C.ink2 }}>{o.why}</div></div>
          </Card>
        ) : null}
        {s.clock ? (
          <div style={{ padding: "12px 14px", borderRadius: 10, background: late ? C.lateSoft : C.s2 }}>
            <div style={{ fontSize: 10.5, fontWeight: 700, letterSpacing: "0.07em", textTransform: "uppercase", color: late ? C.late : C.acc }}>{late && s.clock.late ? s.clock.late : s.clock.label}</div>
            <div style={{ fontFamily: MONO, fontSize: 32, fontWeight: 600, color: late ? C.late : C.ink }}>{clock}</div>
            <div style={{ fontSize: 12, color: C.ink2 }}>{s.clock.rule}</div>
          </div>
        ) : null}
        {s.btn ? <div><Btn t={s.btn.t} press={pressed(f, s.btn.press)} /></div> : null}
      </div>
      <div style={{ flex: 1, padding: "20px 24px", display: "grid", gap: 14, alignContent: "start" }}>
        {(s.boxes ?? []).map((b, i) => <AsideView key={i} a={b} f={f} />)}
        {s.log ? (
          <Card style={{ padding: "16px 18px" }}>
            <Label t="History" />
            <div style={{ display: "grid", gap: 9, marginTop: 10 }}>
              {s.log.filter((l) => vis(f, l.at, l.until)).map((l, i) => (
                <div key={i} style={{ display: "flex", gap: 12, fontSize: 13, color: l.tone === "late" ? C.late : l.tone === "ok" ? C.ok : C.text, fontWeight: l.tone === "ok" ? 600 : 400, ...fadeIn(f, l.at) }}>
                  <span style={{ fontFamily: MONO, color: C.ink2, width: 46, flex: "none" }}>{l.time}</span>{l.t}
                </div>
              ))}
            </div>
          </Card>
        ) : null}
      </div>
    </div>
  );
};

const Toggle: React.FC<{ on: boolean }> = ({ on }) => (
  <span style={{ width: 38, height: 22, borderRadius: 99, background: on ? C.acc : C.line2, position: "relative", display: "inline-block", flex: "none" }}><i style={{ position: "absolute", top: 3, left: on ? 19 : 3, width: 16, height: 16, borderRadius: "50%", background: "#fff" }} /></span>
);

const Rules: React.FC<{ s: Extract<Scene, { kind: "rules" }>; f: number }> = ({ s, f }) => (
  <>
    <H t={s.h} sub={s.sub} right={s.btn ? <Btn t={s.btn} press={pressed(f, s.press)} /> : undefined} />
    <div style={{ margin: "0 24px", border: `1px solid ${C.line}`, borderRadius: 12, overflow: "hidden" }}>
      {s.rows.filter((r) => vis(f, r.at, r.until)).map((r, i) => {
        const changed = r.change !== undefined && f >= r.change;
        return (
          <div key={i} style={{ display: "flex", alignItems: "center", gap: 16, padding: "13px 18px", borderTop: i ? `1px solid ${C.line}` : "none", background: changed ? "#f2f9f5" : "#fff", ...fadeIn(f, r.at) }}>
            <div style={{ flex: 1, minWidth: 0 }}><div style={{ fontSize: 14, fontWeight: 600, color: C.ink }}>{r.a}</div>{r.b ? <div style={{ fontSize: 12.5, color: C.ink2, marginTop: 1 }}>{r.b}</div> : null}</div>
            {r.toggle ? <Toggle on={changed ? !r.on : !!r.on} /> : r.v ? <span style={{ fontFamily: MONO, fontSize: 14, fontWeight: 600, padding: "5px 11px", borderRadius: 8, border: `1px solid ${changed ? C.acc : C.line2}`, color: changed ? C.acc : C.ink, minWidth: 62, textAlign: "center" }}>{changed ? r.to : r.v}</span> : null}
          </div>
        );
      })}
    </div>
    <ModalView m={s.modal} f={f} />
  </>
);

const Code: React.FC<{ s: Extract<Scene, { kind: "code" }>; f: number }> = ({ s, f }) => (
  <>
    <H t={s.h} sub={s.sub} />
    <div style={{ display: "flex", gap: 22, padding: "0 24px" }}>
      {s.side ? (
        <div style={{ width: 300, display: "grid", gap: 10, alignContent: "start" }}>
          {s.side.map((x) => (
            <Card key={x.n} style={{ padding: "12px 14px", borderColor: x.on ? C.acc : C.line, boxShadow: x.on ? `0 0 0 3px ${C.accSoft}` : "none" }}>
              <div style={{ fontSize: 13.5, fontWeight: 600, color: C.ink, display: "flex", justifyContent: "space-between" }}>{x.n}<Pill t="Accepting leads" tone="ok" /></div>
              <div style={{ fontSize: 12, color: C.ink2, marginTop: 3 }}>{x.s}</div>
            </Card>
          ))}
        </div>
      ) : null}
      <div style={{ flex: 1, display: "grid", gap: 12, alignContent: "start" }}>
        <Label t={s.title} />
        <pre style={{ margin: 0, padding: "14px 16px", borderRadius: 12, background: C.s2, fontFamily: MONO, fontSize: 13, lineHeight: 1.7, color: C.text, whiteSpace: "pre-wrap" }}>{s.lines.join("\n")}</pre>
        <div><Btn t={s.press !== undefined && f >= s.press ? s.done : s.btn} ghost={!(s.press !== undefined && f >= s.press)} press={pressed(f, s.press)} /></div>
        {(s.reply ?? []).filter((r) => vis(f, r.at, r.until)).map((r, i) => (
          <div key={i} style={{ padding: "11px 14px", borderRadius: 10, background: r.tone === "ok" ? C.okSoft : C.s2, color: r.tone === "ok" ? C.ok : C.text, fontSize: 13.5, fontWeight: r.tone === "ok" ? 600 : 400, fontFamily: r.tone === "ok" ? MONO : undefined, ...fadeIn(f, r.at) }}>{r.t}</div>
        ))}
      </div>
    </div>
  </>
);

const Chat: React.FC<{ s: Extract<Scene, { kind: "chat" }>; f: number }> = ({ s, f }) => {
  const wa = s.channel === "WhatsApp";
  const typedText = s.compose ? typed(f, s.compose.at, s.compose.t, 40) : "";
  const sent = s.compose && f >= s.compose.send;
  return (
    <div style={{ display: "flex", height: "100%" }}>
      <div style={{ width: 300, padding: "20px 22px", borderRight: `1px solid ${C.line}`, display: "grid", gap: 12, alignContent: "start" }}>
        <div style={{ display: "flex", alignItems: "center", gap: 11 }}><Av n={s.lead.n} size={40} /><div><div style={{ fontSize: 16, fontWeight: 600, color: C.ink }}>{s.lead.n}</div><div style={{ fontSize: 12, color: C.ink2 }}>{s.lead.sub}</div></div></div>
        <div style={{ display: "flex", gap: 6 }}><Pill t={s.channel} tone={wa ? "ok" : "new"} /><Temp t="Hot" /></div>
      </div>
      <div style={{ flex: 1, display: "flex", flexDirection: "column", background: wa ? "#f4f7f2" : "#fff" }}>
        <div style={{ flex: 1, padding: "20px 28px", display: "flex", flexDirection: "column", gap: 10, justifyContent: "flex-end" }}>
          {s.msgs.filter((m) => vis(f, m.at, m.until)).map((m, i) => (
            <div key={i} style={{ alignSelf: m.me ? "flex-end" : "flex-start", maxWidth: 520, padding: "10px 14px", borderRadius: 14, background: m.me ? (wa ? "#d9f2e3" : C.accSoft) : "#fff", border: `1px solid ${C.line}`, fontSize: 13.5, lineHeight: 1.45, color: C.ink, ...fadeIn(f, m.at) }}>
              {m.t}<div style={{ fontSize: 11, color: C.ink2, marginTop: 4 }}>{m.meta}</div>
            </div>
          ))}
          {sent && s.compose ? <div style={{ alignSelf: "flex-end", maxWidth: 520, padding: "10px 14px", borderRadius: 14, background: wa ? "#d9f2e3" : C.accSoft, border: `1px solid ${C.line}`, fontSize: 13.5, lineHeight: 1.45, color: C.ink, ...fadeIn(f, s.compose.send) }}>{s.compose.t}<div style={{ fontSize: 11, color: C.ink2, marginTop: 4 }}>{s.compose.meta}</div></div> : null}
        </div>
        {s.chips ? <div style={{ display: "flex", gap: 8, padding: "0 28px 10px" }}>{s.chips.filter((c) => vis(f, c.at, c.until)).map((c) => <span key={c.t} style={{ padding: "6px 11px", borderRadius: 99, border: `1px solid ${C.line2}`, background: "#fff", fontSize: 12.5, fontWeight: 500, ...fadeIn(f, c.at) }}>{c.t}</span>)}</div> : null}
        <div style={{ display: "flex", gap: 10, alignItems: "center", padding: "12px 20px", borderTop: `1px solid ${C.line}`, background: "#fff" }}>
          <div style={{ flex: 1, minHeight: 38, padding: "9px 12px", border: `1px solid ${C.line2}`, borderRadius: 10, fontSize: 13.5, color: sent || !typedText ? C.ink2 : C.ink }}>{sent ? "Write a reply" : typedText || "Write a reply"}</div>
          <Btn t="Send" press={pressed(f, s.compose?.send)} />
        </div>
      </div>
    </div>
  );
};

const Table: React.FC<{ s: Extract<Scene, { kind: "table" }>; f: number }> = ({ s, f }) => (
  <>
    <H t={s.h} sub={s.sub} right={s.btn ? <Btn t={s.btn} press={pressed(f, s.press)} /> : undefined} />
    {s.banner && vis(f, s.banner.at, s.banner.until) ? <div style={{ margin: "0 24px 12px", padding: "10px 14px", borderRadius: 10, background: s.banner.tone === "warm" ? C.warnSoft : C.okSoft, color: s.banner.tone === "warm" ? C.warn : C.ok, fontSize: 13, fontWeight: 500, ...fadeIn(f, s.banner.at) }}>{s.banner.t}</div> : null}
    <div style={{ margin: "0 24px", border: `1px solid ${C.line}`, borderRadius: 12, overflow: "hidden" }}>
      <div style={{ display: "grid", gridTemplateColumns: s.widths.map((w) => `${w}fr`).join(" "), gap: 12, padding: "9px 16px", background: C.s2, fontSize: 10.5, fontWeight: 700, letterSpacing: "0.07em", textTransform: "uppercase", color: C.ink2 }}>{s.cols.map((c) => <span key={c}>{c}</span>)}</div>
      {s.rows.filter((r) => vis(f, r.at, r.until)).map((r, i) => (
        <div key={i} style={{ display: "grid", gridTemplateColumns: s.widths.map((w) => `${w}fr`).join(" "), gap: 12, alignItems: "center", padding: "11px 16px", borderTop: `1px solid ${C.line}`, fontSize: 13, color: C.text, background: r.at !== undefined && f < r.at + 40 ? "#f2f9f5" : "#fff", ...fadeIn(f, r.at) }}>
          {r.c.map((c, j) => (typeof c === "string" ? <span key={j} style={{ fontWeight: j === 0 ? 600 : 400, color: j === 0 ? C.ink : C.text, whiteSpace: "nowrap", overflow: "hidden", textOverflow: "ellipsis" }}>{c}</span> : <span key={j}><Pill t={c.t} tone={c.tone} /></span>))}
        </div>
      ))}
    </div>
    <ModalView m={s.modal} f={f} />
  </>
);

const Board: React.FC<{ s: Extract<Scene, { kind: "board" }>; f: number }> = ({ s, f }) => {
  const m = s.move;
  const t = m ? p(f, m.at, m.at + 24) : 0;
  const colW = 172, gap = 12, x0 = 24, y0 = 84, cardH = 76;
  return (
    <>
      <H t="Deals" sub="Sales pipeline · open value £18,400" right={<Btn t="+ Add deal" />} />
      {s.cols.map((c, i) => (
        <div key={c.n} style={{ position: "absolute", left: x0 + i * (colW + gap), top: y0, width: colW, bottom: 18, background: C.s2, borderRadius: 12, padding: 10 }}>
          <div style={{ fontSize: 12.5, fontWeight: 700, color: C.ink, display: "flex", justifyContent: "space-between" }}>{c.n}<span style={{ fontFamily: MONO, color: C.ink2, fontWeight: 500 }}>{c.v}</span></div>
        </div>
      ))}
      {s.cols.flatMap((c, i) => c.cards.map((card, j) => {
        const moving = m && m.from === i && m.card === j;
        const left = x0 + i * (colW + gap) + 8 + (moving ? (m!.to - m!.from) * (colW + gap) * t : 0);
        const top = y0 + 34 + j * (cardH + 8) - (moving ? 0 : 0);
        return (
          <div key={card.t} style={{ position: "absolute", left, top, width: colW - 16, height: cardH, background: "#fff", border: `1px solid ${moving && t > 0 && t < 1 ? C.acc : C.line}`, borderRadius: 10, padding: "9px 11px", boxShadow: moving && t > 0 && t < 1 ? "0 14px 30px -12px rgba(12,26,20,.35)" : "none", zIndex: moving ? 5 : 1, transform: moving && t > 0 && t < 1 ? "rotate(-1.5deg)" : "none" }}>
            <div style={{ fontSize: 13, fontWeight: 600, color: C.ink, whiteSpace: "nowrap", overflow: "hidden", textOverflow: "ellipsis" }}>{card.t}</div>
            <div style={{ fontSize: 11.5, color: C.ink2 }}>{card.s}</div>
            <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", marginTop: 5 }}><span style={{ fontFamily: MONO, fontSize: 12.5, fontWeight: 600 }}>{card.v}</span>{card.flag && vis(f, card.flag.at, card.flag.until) ? <Pill t={card.flag.t} tone={card.flag.tone} /> : null}</div>
          </div>
        );
      }))}
    </>
  );
};

const Stats: React.FC<{ s: Extract<Scene, { kind: "stats" }>; f: number }> = ({ s, f }) => (
  <>
    <H t={s.h} sub={s.sub} />
    <div style={{ display: "grid", gridTemplateColumns: `repeat(${s.kpis.length}, 1fr)`, gap: 12, padding: "0 24px" }}>
      {s.kpis.map((k, i) => {
        const v = k.v * p(f, 6 + i * 4, 40 + i * 4);
        const txt = (k.fmt ?? "{}").replace("{}", Number.isInteger(k.v) ? Math.round(v).toLocaleString("en-GB") : v.toFixed(1));
        return (
          <Card key={k.l} style={{ padding: "14px 16px" }}>
            <Label t={k.l} />
            <div style={{ fontFamily: MONO, fontSize: 28, fontWeight: 600, marginTop: 6, color: k.tone === "late" ? C.late : k.tone === "ok" ? C.ok : C.ink }}>{txt}</div>
          </Card>
        );
      })}
    </div>
    <div style={{ display: "flex", gap: 12, padding: "12px 24px 0" }}>
      {s.bars ? (
        <Card style={{ flex: 1.4, padding: "16px 18px" }}>
          <Label t={s.bars.title} />
          <div style={{ display: "grid", gap: 11, marginTop: 12 }}>
            {s.bars.items.map((b, i) => {
              const max = Math.max(...s.bars!.items.map((x) => x.v));
              const w = (b.v / max) * p(f, 20 + i * 5, 60 + i * 5);
              return (
                <div key={b.l} style={{ display: "grid", gridTemplateColumns: "150px 1fr 70px", alignItems: "center", gap: 12, fontSize: 13 }}>
                  <span>{b.l}</span>
                  <span style={{ height: 14, borderRadius: 4, background: C.s3, overflow: "hidden" }}><i style={{ display: "block", height: "100%", width: `${w * 100}%`, background: i === 0 ? C.acc : "#5aa483", borderRadius: 4 }} /></span>
                  <span style={{ fontFamily: MONO, textAlign: "right" }}>{b.t ?? b.v}</span>
                </div>
              );
            })}
          </div>
        </Card>
      ) : null}
      {s.list ? (
        <Card style={{ flex: 1, padding: "16px 18px" }}>
          <Label t={s.list.title} />
          <div style={{ display: "grid", gap: 10, marginTop: 12 }}>
            {s.list.items.filter((x) => vis(f, x.r.at)).map((x) => <div key={x.l} style={{ display: "flex", justifyContent: "space-between", fontSize: 13, ...fadeIn(f, x.r.at) }}><span>{x.l}</span><Pill t={x.r.t} tone={x.r.tone} /></div>)}
          </div>
        </Card>
      ) : null}
    </div>
  </>
);

const Site: React.FC<{ s: Extract<Scene, { kind: "site" }>; f: number }> = ({ s, f }) => (
  <div style={{ display: "flex", height: "100%", background: "#fbf8f3" }}>
    <div style={{ flex: 1, padding: "40px 46px" }}>
      <div style={{ fontSize: 15, fontWeight: 700, color: "#1d3557" }}>Northway Plumbing and Heating</div>
      <div style={{ fontSize: 38, fontWeight: 700, lineHeight: 1.1, color: "#13243d", marginTop: 46, letterSpacing: "-0.02em" }}>Leaks, boilers and bathrooms across Leeds.</div>
      <div style={{ fontSize: 16, color: "#4a5568", marginTop: 16, lineHeight: 1.5 }}>Same-day call-outs, fixed prices, Gas Safe engineers.</div>
      <div style={{ fontSize: 11.5, color: "#8a8f98", marginTop: 40 }}>A made-up business, used only to show the form.</div>
    </div>
    <div style={{ width: 470, padding: "26px 30px", background: "#fff", borderLeft: "1px solid #ece6dc", display: "grid", gap: 11, alignContent: "start", position: "relative" }}>
      <div style={{ fontSize: 18, fontWeight: 700, color: "#13243d" }}>Request a call-back</div>
      {f < s.thanks ? (
        <>
          {s.fields.map((x) => <Field key={x.l} l={x.l} v={x.v} at={x.at} area={x.area} check={x.check} f={f} w={410} />)}
          <span style={{ display: "inline-flex", justifyContent: "center", alignItems: "center", height: 40, borderRadius: 8, background: "#1d3557", color: "#fff", fontWeight: 600, fontSize: 14, transform: pressed(f, s.press) ? "scale(0.96)" : "none" }}>Send</span>
        </>
      ) : (
        <div style={{ marginTop: 40, padding: 20, borderRadius: 12, background: "#eef6f1", color: "#1d5a3d", fontSize: 15, lineHeight: 1.5, ...fadeIn(f, s.thanks) }}>Thank you. We have your message and will reply soon.</div>
      )}
    </div>
  </div>
);

const Book: React.FC<{ s: Extract<Scene, { kind: "book" }>; f: number }> = ({ s, f }) => (
  <div style={{ display: "flex", height: "100%", background: "#fff" }}>
    <div style={{ width: 360, padding: "34px 34px", borderRight: `1px solid ${C.line}` }}>
      <div style={{ fontSize: 13, color: C.ink2 }}>Northway Plumbing and Heating</div>
      <div style={{ fontSize: 24, fontWeight: 600, color: C.ink, marginTop: 6 }}>Home visit</div>
      <div style={{ fontSize: 13.5, color: C.ink2, marginTop: 10, lineHeight: 1.5 }}>45 minutes · London time (GMT)</div>
      <div style={{ fontSize: 13.5, color: C.text, marginTop: 18, lineHeight: 1.5 }}>Pick a time that suits you. You get an email with the details and a link to change it.</div>
    </div>
    <div style={{ flex: 1, padding: "30px 34px", position: "relative" }}>
      <Label t="Choose a time" />
      <div style={{ display: "grid", gridTemplateColumns: `repeat(${s.days.length}, 1fr)`, gap: 12, marginTop: 14 }}>
        {s.days.map((d, i) => (
          <div key={d} style={{ display: "grid", gap: 8, alignContent: "start" }}>
            <div style={{ fontSize: 13, fontWeight: 600, color: C.ink, textAlign: "center" }}>{d}</div>
            {s.slots[i].map((t, j) => { const on = s.pick[0] === i && s.pick[1] === j && f >= s.press; return <span key={t} style={{ height: 36, display: "grid", placeItems: "center", borderRadius: 8, border: `1px solid ${on ? C.acc : C.line2}`, background: on ? C.acc : "#fff", color: on ? "#fff" : C.ink, fontFamily: MONO, fontSize: 13, fontWeight: 500 }}>{t}</span>; })}
          </div>
        ))}
      </div>
      <ModalView m={{ title: "You are booked", text: `${s.days[s.pick[0]]} at ${s.slots[s.pick[0]][s.pick[1]]}, London time. The confirmation email is on its way.`, at: s.confirm }} f={f} />
    </div>
  </div>
);

export const SceneView: React.FC<{ s: Scene; f: number }> = ({ s, f }) => {
  switch (s.kind) {
    case "list": return <List s={s} f={f} />;
    case "form": return <Form s={s} f={f} />;
    case "detail": return <Detail s={s} f={f} />;
    case "rules": return <Rules s={s} f={f} />;
    case "code": return <Code s={s} f={f} />;
    case "chat": return <Chat s={s} f={f} />;
    case "table": return <Table s={s} f={f} />;
    case "board": return <Board s={s} f={f} />;
    case "stats": return <Stats s={s} f={f} />;
    case "site": return <Site s={s} f={f} />;
    case "book": return <Book s={s} f={f} />;
  }
};

export { Cursor };
export type { CursorKey };
