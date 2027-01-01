# Changelog

## [1.2.0] - 2027-01-01
- New option *Lab Tutor hints* of a question: with the plugin `local_labtutor` 0.8.0 or later installed and switched on, students can ask for hints on that question, also in a quiz. Off by default. The option is kept in Moodle XML and in backups.

## [1.1.1] - 2026-12-30
- Fixed: the preview in the editing form shows the uploaded model, also right after the upload, so its parts can be clicked.
- Fixed: the quiz statistics group the responses by right part, wrong part and 3D point in all three answer modes.
- Fixed: the review of a partly right response marks the right picks green and only the wrong ones red. A pick that is not judged is blue, so its colour no longer suggests that it is right.
- Fixed: the display names of the parts are not sent to the browser while the part names are hidden.
- Fixed: more than six questions on the screen no longer keep restarting each other's 3D model.
- Fixed: the starting camera view is validated, and choosing another model clears it.
- Fixed: no developer warning about too much data passed to JavaScript.
- Added: tests of the uploaded model in Moodle XML and in course backup and restore.

## [1.1.0] - 2026-12-30
- Added: multi-part selection mode (`selectionmode = multi`) with partial credit grading that activates `partiallycorrectfeedback`.
- Added: 3D point / hotspot mode (`selectionmode = point`) with Euclidean distance tolerance for single-mesh models without named parts.
- Added: human-readable part display aliases (`Mesh_Name = Display Name`) shown in summaries, reviews and quiz statistics.
- Added: saved starting camera view (`Use current view` / `Reset view`) in the editing preview (requires `mod_gear` 5.2.0 and `filter_gear` 1.1.0).
- Added: response classification (`classify_response()`) for per-part Quiz Statistics reports, including wrong picks.

## [1.0.0] - 2026-12-30
- Added: colour-coded visual review highlighting (green for right parts, red for an incorrect student pick, with a colour legend).
- Added: lazy WebGL mounting and shared viewer pool so multi-question quiz pages stay responsive without losing WebGL contexts.
- Added: native `.glb`/`.gltf` file upload stored directly in the question (`qtype_gear/model`), included in course backups and Moodle XML export/import.
- Added: clickable list of all model parts in the editing form, auto-detected animation clips, configurable viewer height (200 to 800 px), and dynamic library list from `mod_gear\local\library`.
- Added: question test helper, save/load and Moodle XML round-trip tests, and privacy provider test.
- Changed: maturity raised to stable (`MATURITY_STABLE`).

## [0.3.0] - 2026-12-30
- Added: option to hide the internal 3D part name while the student is answering (enabled by default; revealed during review).
- Added: Clear selection button and loading/error status messages for the 3D viewer and editing preview.
- Fixed: accessible aria-label on the 3D canvas in attempts and in the editing preview.
- Fixed: question identity hash exclusion paths on restore (`/gear/id`, `/gear/questionid`).
- Changed: maturity raised from alpha to beta.

## [0.2.1] - 2026-12-30
- Fixed: the question type has its own icon in the question bank and in the list of question types (the icon was missing).

## [0.2.0] - 2026-12-24
- Fixed: the feedback for right, partly right and wrong responses is saved, shown to the student, and kept in backups and Moodle XML.
- Fixed: images in this feedback and in hints are shown, moved and deleted with the question.

## [0.1.1] - 2026-12-24
- Fixed: hints are saved, also when a question is imported from Moodle XML.

## [0.1.0] - 2026-12-13

### Added
- First release.
