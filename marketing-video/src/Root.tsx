import React from "react";
import { Composition } from "remotion";
import { JourneyVideo, TourVideo } from "./Journeys";
import { JOURNEYS } from "./data";
import { journeyTimeline, tourTimeline } from "./timing";

// Drawn in a 1280x720 space. Render with --scale=1.5 for 1920x1080.
export const RemotionRoot: React.FC = () => (
  <>
    {JOURNEYS.map((j) => (
      <Composition key={j.id} id={`journey-${j.id}`} component={JourneyVideo} defaultProps={{ id: j.id }} durationInFrames={journeyTimeline(j.id).total} fps={30} width={1280} height={720} />
    ))}
    <Composition id="portal-tour" component={TourVideo} durationInFrames={tourTimeline().total} fps={30} width={1280} height={720} />
  </>
);
