"use strict";

const root = document.getElementById("app");
const storageKey = "codetrack-public-demo-v1";
let tracks = [];
let progress = { lessons: {}, passed: {}, projects: {} };

try {
  const saved = JSON.parse(localStorage.getItem(storageKey));
  if (saved && saved.lessons && saved.passed && saved.projects) progress = saved;
} catch (_) { /* Start with an empty demo when storage is unavailable. */ }

function save() {
  try { localStorage.setItem(storageKey, JSON.stringify(progress)); } catch (_) {}
}

function element(tag, props, ...children) {
  const node = document.createElement(tag);
  for (const [key, value] of Object.entries(props || {})) {
    if (key.startsWith("on")) node.addEventListener(key.slice(2), value);
    else if (key === "class") node.className = value;
    else if (value !== null && value !== undefined) node.setAttribute(key, value);
  }
  for (const child of children.flat(Infinity)) {
    if (child !== null && child !== undefined) node.append(child instanceof Node ? child : document.createTextNode(String(child)));
  }
  return node;
}
const link = (text, href, style) => element("a", { href, class: style }, text);
const paragraph = (text, style) => element("p", { class: style }, text);
const heading = (text, tag = "h2") => element(tag, {}, text);
const key = (slug, level) => slug + ":" + level;
const lessonKey = (slug, level, index) => key(slug, level) + ":" + index;
const passed = (slug, level) => Boolean(progress.passed[key(slug, level)]);
const unlocked = (slug, level) => level === 1 || passed(slug, level - 1);
const complete = slug => [1, 2, 3].every(level => passed(slug, level));
const countLessons = (slug, level) => [0, 1, 2, 3].filter(i => progress.lessons[lessonKey(slug, level, i)]).length;
const findTrack = slug => tracks.find(track => track.slug === slug);
const findLevel = (track, number) => track && track.levels.find(level => level.number === number);

function show(...nodes) {
  root.replaceChildren(...nodes);
}
function back(text, href) {
  return link("← " + text, href, "back");
}
function notice(text, success = false) {
  return paragraph(text, "notice" + (success ? " success" : ""));
}
function code(text) {
  return element("pre", {}, element("code", {}, text));
}
function panel(...children) {
  return element("section", { class: "panel" }, children);
}
function progressBar(amount) {
  const bar = element("div", { class: "bar", role: "progressbar", "aria-valuenow": amount, "aria-valuemin": 0, "aria-valuemax": 100 },
    element("span", {}));
  bar.firstChild.style.width = amount + "%";
  return bar;
}

function home() {
  const sessions = tracks.reduce((sum, track) => sum + track.levels.length, 0);
  const lessons = tracks.reduce((sum, track) => sum + track.levels.length * 4, 0);
  const hero = element("section", { class: "hero" },
    paragraph("CodeTrack learning platform", "eyebrow"),
    heading("Learn coding one level at a time", "h1"),
    paragraph("Explore guided lessons, practice with quizzes, and earn progress badges in this interactive preview."),
    element("div", { class: "stats" },
      [[tracks.length, "Tracks"], [sessions, "Quiz sessions"], [lessons, "Lessons"]].map(([n, label]) =>
        element("div", { class: "stat" }, element("strong", {}, n), label))));
  const cards = element("div", { class: "grid", id: "tracks" }, tracks.map(track =>
    element("article", { class: "card" },
      element("span", { class: "tag" }, track.levels.length + " levels in preview"),
      heading(track.name, "h3"), paragraph(track.description, "muted"),
      link("Explore track", "#track/" + track.slug, "action"))));
  show(hero, heading("Learning tracks"), paragraph("Choose a track to explore its lessons and quizzes.", "muted"), cards,
    notice("This public preview saves progress in your browser. Some levels are available only in the full PHP and MySQL project."));
}

function trackPage(track) {
  const levels = [1, 2, 3].map(number => {
    const level = findLevel(track, number);
    if (!level) return panel(heading("Level " + number, "h3"), paragraph("Available in the full project.", "muted"));
    const done = countLessons(track.slug, number);
    const title = "Level " + number + " · " + level.name;
    if (!unlocked(track.slug, number)) return panel(heading(title, "h3"), paragraph("Pass the previous level to unlock.", "muted"));
    const topics = element("div", { class: "topics" }, level.topics.map((topic, i) =>
      link(topic.title + (progress.lessons[lessonKey(track.slug, number, i)] ? " ✓" : " →"),
        "#lesson/" + track.slug + "/" + number + "/" + i, "topic")));
    const quiz = done === level.topics.length
      ? link(passed(track.slug, number) ? "Review quiz" : "Start 15-question quiz", "#quiz/" + track.slug + "/" + number, "action")
      : paragraph("Complete all four lessons to unlock the quiz.", "muted");
    return panel(element("div", { class: "row" }, heading(title, "h3"),
      element("span", { class: "tag" }, passed(track.slug, number) ? "Passed" : done + "/4 lessons")),
      paragraph(level.focus, "muted"), progressBar(done * 25), topics, quiz);
  });
  show(back("All tracks", "#home"), heading(track.name, "h1"), paragraph(track.description, "muted"), ...levels);
}

function lessonPage(track, level, index) {
  const topic = level && level.topics[index];
  if (!topic || !unlocked(track.slug, level.number)) return trackPage(track);
  const id = lessonKey(track.slug, level.number, index);
  const done = Boolean(progress.lessons[id]);
  const mark = element("button", { class: "action", type: "button", onclick: () => {
    progress.lessons[id] = true;
    save();
    location.hash = "#track/" + track.slug;
  } }, done ? "Back to level" : "Mark lesson complete");
  if (done) mark.onclick = () => { location.hash = "#track/" + track.slug; };
  show(back("Back to track", "#track/" + track.slug), paragraph(track.name + " · Level " + level.number, "eyebrow"),
    heading(topic.title, "h1"), panel(paragraph(topic.text), heading("Example"), code(topic.example), mark));
}

function shuffle(items) {
  const copy = items.slice();
  for (let i = copy.length - 1; i > 0; i--) {
    const j = Math.floor(Math.random() * (i + 1));
    [copy[i], copy[j]] = [copy[j], copy[i]];
  }
  return copy;
}

function quizPage(track, level) {
  if (!level || !unlocked(track.slug, level.number) || countLessons(track.slug, level.number) !== level.topics.length)
    return trackPage(track);
  const rows = level.examples;
  const questions = [];
  for (const row of rows) {
    for (const [type, column, snippet, explanation] of [
      ["Multiple choice", 0, row[1], row[5]],
      ["Predict the result", 2, row[1], "Expected result: " + row[2] + ". " + row[5]],
      ["Find the error", 4, row[3], row[4] + " " + row[5]]
    ]) {
      questions.push({ type, snippet, explanation, correct: row[column],
        options: shuffle(rows.map(item => item[column])) });
    }
  }
  const form = element("form", {});
  questions.forEach((q, i) => {
    const field = element("fieldset", { class: "question" },
      element("legend", {}, (i + 1) + ". " + q.type), code(q.snippet));
    q.options.forEach((option, j) => field.append(element("label", { class: "choice" },
      element("input", { type: "radio", name: "q" + i, value: j, required: "required" }), option)));
    form.append(field);
  });
  form.append(element("button", { type: "submit", class: "action" }, "Check answers"));
  form.addEventListener("submit", event => {
    event.preventDefault();
    const answers = new FormData(form);
    const correct = questions.map((q, i) => q.options[Number(answers.get("q" + i))] === q.correct);
    const score = correct.filter(Boolean).length;
    if (score >= 12) {
      progress.passed[key(track.slug, level.number)] = true;
      save();
    }
    const retry = element("button", { class: "secondary", type: "button", onclick: () => quizPage(track, level) }, "Retry quiz");
    const result = panel(heading(score + "/15 · " + (score >= 12 ? "Passed" : "Try again")),
      notice(score >= 12 ? "Level passed. Your progress is saved in this browser." : "You need 12/15 to pass. You can retry.", score >= 12),
      link("Back to track", "#track/" + track.slug, "action"), " ",
      retry);
    const reviews = questions.map((q, i) => panel(heading((i + 1) + ". " + q.type + " · " + (correct[i] ? "Correct" : "Review"), "h3"),
      paragraph("Answer: " + q.correct), paragraph(q.explanation, "muted")));
    form.replaceWith(result, ...reviews);
    result.scrollIntoView({ behavior: "smooth" });
  });
  show(back("Back to track", "#track/" + track.slug), heading(track.name + " · " + level.name + " quiz", "h1"),
    notice("15 questions · Pass with 12/15 · Unlimited retries"), form);
}

function projectsPage() {
  const cards = tracks.map(track => {
    if (!complete(track.slug)) return panel(heading(track.name, "h3"),
      paragraph("Complete all three levels to unlock project ideas in the full project.", "muted"),
      link("Explore track", "#track/" + track.slug, "secondary"));
    return panel(heading(track.name, "h3"), track.projects.map((project, i) => {
      const id = track.slug + ":" + i;
      const button = element("button", { class: "secondary", type: "button", onclick: () => {
        progress.projects[id] = true; save(); projectsPage();
      } }, progress.projects[id] ? "Badge earned" : "Mark complete");
      if (progress.projects[id]) button.disabled = true;
      return element("div", { class: "topic" }, element("span", {}, project), button);
    }));
  });
  show(heading("Project ideas", "h1"), paragraph("Finish a track to unlock its project ideas and badges.", "muted"), ...cards);
}

function rewardsPage() {
  const levels = Object.keys(progress.passed).length;
  const finished = tracks.filter(track => complete(track.slug));
  const projects = Object.keys(progress.projects).length;
  const points = levels * 100 + finished.length * 300 + projects * 25;
  show(heading("Rewards", "h1"), paragraph("Your demo achievements are saved on this device.", "muted"),
    element("div", { class: "grid" }, [[points, "Points"], [levels, "Levels passed"], [finished.length, "Track badges"], [projects, "Project badges"]]
      .map(([n, label]) => element("div", { class: "card" }, heading(String(n), "h3"), paragraph(label, "muted")))),
    panel(heading("Track badges"), finished.length ? finished.map(track =>
      element("div", { class: "topic" }, element("span", {}, "✓ " + track.name),
        link("View certificate", "#certificate/" + track.slug, "secondary")))
      : paragraph("Pass all three levels in a track to earn its badge.", "muted")));
}

function certificatePage(track) {
  if (!complete(track.slug)) return rewardsPage();
  show(back("Back to rewards", "#rewards"),
    panel(paragraph("CodeTrack", "eyebrow"), heading("Certificate of completion", "h1"),
      paragraph("Awarded to CodeTrack learner for completing all three levels of", "muted"),
      heading(track.name), paragraph("Interactive demo certificate", "muted"),
      element("button", { class: "action", type: "button", onclick: () => window.print() }, "Print certificate")));
}

function render() {
  const parts = (location.hash.slice(1) || "home").split("/");
  const track = findTrack(parts[1]);
  const level = findLevel(track, Number(parts[2]));
  if (parts[0] === "track" && track) return trackPage(track);
  if (parts[0] === "lesson" && track && level) return lessonPage(track, level, Number(parts[3]));
  if (parts[0] === "quiz" && track && level) return quizPage(track, level);
  if (parts[0] === "certificate" && track) return certificatePage(track);
  if (parts[0] === "projects") return projectsPage();
  if (parts[0] === "rewards") return rewardsPage();
  home();
}

fetch("./data.json").then(response => {
  if (!response.ok) throw new Error("Could not load demo content");
  return response.json();
}).then(data => {
  tracks = data;
  render();
  window.addEventListener("hashchange", () => { render(); window.scrollTo(0, 0); });
}).catch(() => show(notice("The demo content could not be loaded. Please refresh the page.")));
