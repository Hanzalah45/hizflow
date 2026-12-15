import { JOURNEYS, TOUR, Chapter } from "./data";

export const FPS = 30;
export const INTRO = 75;
export const OUTRO = 75;
export const chapterFrames = (c: Chapter) => Math.round((c.sec ?? 6) * FPS) + 15;

export const journeyTimeline = (id: string) => {
  const j = JOURNEYS.find((x) => x.id === id)!;
  let at = INTRO;
  const items = j.chapters.map((c, i) => { const from = at; at += chapterFrames(c); return { c, i, from, dur: chapterFrames(c) }; });
  return { j, items, total: at + OUTRO };
};

export const tourTimeline = () => {
  let at = INTRO;
  const items = TOUR.map(([id, idx], i) => { const j = JOURNEYS.find((x) => x.id === id)!; const c = j.chapters[idx]; const from = at; at += chapterFrames(c); return { c, i, j, from, dur: chapterFrames(c) }; });
  return { items, total: at + OUTRO };
};
