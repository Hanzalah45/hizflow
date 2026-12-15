import React from "react";
import { AbsoluteFill, Sequence, useCurrentFrame, interpolate } from "remotion";
import { C, MONO, Stage, Window, Caption, p, CONTENT } from "./kit";
import { SceneView, Scene, Cursor, CursorKey } from "./scenes";
import { Chapter } from "./data";
import { journeyTimeline, tourTimeline } from "./timing";

const W = CONTENT.w, HH = CONTENT.h;
const head = (sub?: string) => (sub ? 76 : 58);
const fieldH = (x: { area?: boolean; check?: boolean }) => (x.check ? 18 : x.area ? 84 : 58);

// Where the pointer goes, and when it clicks, for each kind of scene.
function cursorFor(s: Scene): CursorKey[] {
  const go = (at: number, x: number, y: number): CursorKey[] => [[Math.max(0, at - 34), x + 140, Math.min(HH - 20, y + 90)], [at - 4, x, y], [at, x, y, true], [at + 60, x, y]];
  switch (s.kind) {
    case "form": {
      if (s.press === undefined) return [];
      const y = head(s.sub) + 4 + s.fields.reduce((a, x) => a + fieldH(x) + 13, 0) + 4 + 17;
      return go(s.press, 84, y);
    }
    case "rules":
    case "table":
      if (s.press === undefined) return [];
      return go(s.press, W - 24 - 55, 40);
    case "code": {
      if (s.press === undefined) return [];
      const x0 = 24 + (s.side ? 322 : 0);
      const y = head(s.sub) + 14 + 12 + s.lines.length * 22.1 + 28 + 12 + 17;
      return go(s.press, x0 + 50, y);
    }
    case "chat":
      return s.compose ? go(s.compose.send, W - 55, HH - 31) : [];
    case "book": {
      const n = s.days.length, colW = (W - 360 - 68 - 12 * (n - 1)) / n;
      return go(s.press, 360 + 34 + s.pick[0] * (colW + 12) + colW / 2, 30 + 14 + 14 + 18 + 8 + s.pick[1] * 44 + 18);
    }
    case "site": {
      let y = 26 + 25 + 11;
      for (const x of s.fields) y += fieldH(x) + 11;
      return go(s.press, W - 470 + 30 + 205, y + 20);
    }
    case "list": {
      const i = s.rows.findIndex((r) => r.hl !== undefined && r.at === undefined);
      return i < 0 ? [] : go(s.rows[i].hl! + 10, 420, head(s.sub) + (s.chips ? 40 : 0) + 30 + i * 62 + 31);
    }
    case "detail": {
      if (!s.btn?.press) return [];
      const y = 20 + 44 + 14 + (s.chips ? 34 : 0) + (s.msg ? (s.msg.length > 60 ? 77 : 58) : 0) + (s.owner ? 78 : 0) + (s.clock ? 104 : 0) + 17;
      return go(s.btn.press, 84, y);
    }
    case "board": {
      if (!s.move) return [];
      const m = s.move, sx = 24 + m.from * 184 + 8 + 78, sy = 84 + 34 + m.card * 84 + 38, tx = 24 + m.to * 184 + 8 + 78;
      return [[m.at - 30, sx + 120, sy + 80], [m.at - 2, sx, sy], [m.at, sx, sy, true], [m.at + 24, tx, sy], [m.at + 80, tx, sy]];
    }
    default:
      return [];
  }
}

const ChapterView: React.FC<{ c: Chapter; n: number; total: number; journey: string; dur: number }> = ({ c, n, total, journey, dur }) => {
  const f = useCurrentFrame();
  const fade = interpolate(f, [0, 10, dur - 6, dur], [0, 1, 1, 1], { extrapolateLeft: "clamp", extrapolateRight: "clamp" });
  return (
    <AbsoluteFill style={{ opacity: fade }}>
      <Window url={c.url} nav={c.nav} site={c.site}>
        <div style={{ position: "absolute", inset: 0, opacity: p(f, 0, 12), transform: `translateX(${(1 - p(f, 0, 14)) * 12}px)` }}>
          <SceneView s={c.s} f={f} />
        </div>
        <Cursor keys={cursorFor(c.s)} f={f} />
      </Window>
      <Caption n={n} total={total} journey={journey} title={c.title} text={c.text} f={f} />
    </AbsoluteFill>
  );
};

const Card: React.FC<{ kicker: string; title: string; text: string; dur: number }> = ({ kicker, title, text, dur }) => {
  const f = useCurrentFrame();
  const a = p(f, 4, 22);
  const out = interpolate(f, [dur - 10, dur], [1, 0], { extrapolateLeft: "clamp", extrapolateRight: "clamp" });
  return (
    <AbsoluteFill style={{ background: C.dark, display: "grid", placeItems: "center", opacity: out }}>
      <div style={{ textAlign: "center", opacity: a, transform: `translateY(${(1 - a) * 14}px)` }}>
        <div style={{ fontSize: 46, fontWeight: 700, color: "#fff", letterSpacing: "-0.04em" }}>h<span style={{ color: C.lateSolid }}>.</span> <span style={{ fontSize: 30, letterSpacing: "-0.02em" }}>HizFlow</span></div>
        <div style={{ marginTop: 26, fontSize: 14, fontWeight: 600, letterSpacing: "0.1em", textTransform: "uppercase", color: "#7fc4a3" }}>{kicker}</div>
        <div style={{ marginTop: 10, fontSize: 44, fontWeight: 600, color: "#fff", letterSpacing: "-0.025em" }}>{title}</div>
        <div style={{ marginTop: 12, fontSize: 19, color: "#b2c2ba" }}>{text}</div>
      </div>
    </AbsoluteFill>
  );
};

const Outro: React.FC = () => {
  const f = useCurrentFrame();
  const a = p(f, 4, 22);
  return (
    <AbsoluteFill style={{ background: C.dark, display: "grid", placeItems: "center" }}>
      <div style={{ textAlign: "center", opacity: a }}>
        <div style={{ fontSize: 40, fontWeight: 600, color: "#fff", letterSpacing: "-0.025em" }}>Every enquiry gets an owner and a deadline.</div>
        <div style={{ marginTop: 18, fontFamily: MONO, fontSize: 20, color: "#7fc4a3" }}>hizflow.tech</div>
      </div>
    </AbsoluteFill>
  );
};

export const JourneyVideo: React.FC<{ id: string }> = ({ id }) => {
  const { j, items, total } = journeyTimeline(id);
  return (
    <Stage>
      <Sequence durationInFrames={75}><Card kicker="Product tour" title={j.name} text={`${items.length} short steps, with sample data`} dur={75} /></Sequence>
      {items.map(({ c, i, from, dur }) => (
        <Sequence key={i} from={from} durationInFrames={dur}><ChapterView c={c} n={i + 1} total={items.length} journey={j.name} dur={dur} /></Sequence>
      ))}
      <Sequence from={total - 75} durationInFrames={75}><Outro /></Sequence>
    </Stage>
  );
};

export const TourVideo: React.FC = () => {
  const { items, total } = tourTimeline();
  return (
    <Stage>
      <Sequence durationInFrames={75}><Card kicker="Product tour" title="HizFlow in two minutes" text="From the first enquiry to the report, with sample data" dur={75} /></Sequence>
      {items.map(({ c, i, j, from, dur }) => (
        <Sequence key={i} from={from} durationInFrames={dur}><ChapterView c={c} n={i + 1} total={items.length} journey={j.name} dur={dur} /></Sequence>
      ))}
      <Sequence from={total - 75} durationInFrames={75}><Outro /></Sequence>
    </Stage>
  );
};
