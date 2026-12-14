"""
Generates the ACF field groups (theme/acf-json/) and block.json files
(theme/blocks/<name>/block.json) for the FSG blocks.

    python3 scripts/build-blocks.py

Edit the `groups` table below, then run it. Render templates
(theme/blocks/<name>/render.php) are hand-written and not touched. Field keys
are derived from block + field names, so renaming a field orphans its saved
content: add a new field instead.
"""
import json, os, time
THEME = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "theme")
MOD = int(time.time())

def base(block, name, label, type_, **kw):
    f = {"key": f"field_fsg_{block}_{name}", "label": label, "name": name, "type": type_,
         "instructions": kw.pop("instructions", ""), "required": kw.pop("required", 0),
         "conditional_logic": 0, "wrapper": {"width": "", "class": "", "id": ""}}
    kw.pop("width", None)
    f.update(kw); return f
def text(b, n, l, maxlength="", **kw): return base(b, n, l, "text", default_value="", placeholder="", prepend="", append="", maxlength=maxlength, **kw)
def area(b, n, l, rows=3, **kw): return base(b, n, l, "textarea", default_value="", placeholder="", maxlength="", rows=rows, new_lines="", **kw)
def link(b, n, l, **kw): return base(b, n, l, "link", return_format="array", **kw)
def wysiwyg(b, n, l, **kw): return base(b, n, l, "wysiwyg", default_value="", tabs="visual", toolbar="basic", media_upload=0, delay=0, **kw)
def email(b, n, l, **kw): return base(b, n, l, "email", default_value="", placeholder="", prepend="", append="", **kw)
def tf(b, n, l, msg, **kw): return base(b, n, l, "true_false", message=msg, default_value=0, ui=1, ui_on_text="", ui_off_text="", **kw)
def tab(b, n, l): 
    f = base(b, "tab_" + n, l, "tab", placement="top", endpoint=0); f["name"] = ""; return f
def select(b, n, l, choices, default_value=False, **kw): return base(b, n, l, "select", choices=choices, default_value=default_value, return_format="value", multiple=0, allow_null=1 if not choices else 0, ui=0, ajax=0, placeholder="", **kw)
def repeater(b, n, l, subs, button, collapsed, **kw):
    f = base(b, n, l, "repeater", layout="block", pagination=0, min=0, max=0, collapsed=f"field_fsg_{b}_{n}_{collapsed}", button_label=button, rows_per_page=20, **kw)
    for s in subs:
        s["key"] = f"field_fsg_{b}_{n}_{s['name']}"; s["parent_repeater"] = f["key"]
    f["sub_fields"] = subs; return f

def head(b, lede=True, lede_note=""):
    out = [text(b, "eyebrow", "Eyebrow", instructions="Small label above the headline."),
           text(b, "heading", "Headline", required=1)]
    if lede: out.append(area(b, "lede", "Intro", instructions=lede_note or "Shown to the right of the headline on desktop."))
    return out

BOARD_HELP = ("One tile per character. Put a color in square brackets for a blank colored tile: "
              "[pink] [blue] [orange] [purple] [deep-blue] [ink]. Spaces only separate words; they are not tiles. "
              "The board is 12 tiles wide, so the total must be a multiple of 12.")
COLORS = {"pink": "Pink", "blue": "Blue", "orange": "Orange", "purple": "Purple", "deep-blue": "Deep blue"}


# Block inserter search terms, beyond "fsg".
KEYWORDS = {"results": ["stats", "results"]}

groups = {
 "hero": ("Hero", "Split-flap headline board, intro, and the track-record counter.", "align-full-width", None, [
    tab("hero", "board", "Board"),
    text("hero", "board_heading", "Headline (read by screen readers)", required=1,
         instructions="The page's main heading. Screen readers read this instead of the tiles, so keep it in sync with the board."),
    text("hero", "board_tiles", "Board tiles", required=1, instructions=BOARD_HELP),
    tab("hero", "intro", "Intro"),
    text("hero", "eyebrow", "Eyebrow"),
    area("hero", "statement", "Statement", rows=2),
    link("hero", "primary_link", "Button", instructions="Pink pill button."),
    link("hero", "secondary_link", "Secondary link"),
    area("hero", "body", "Paragraph", rows=4),
    tab("hero", "stat", "Stat"),
    text("hero", "stat_label", "Label"),
    text("hero", "stat_before", "Before", instructions="Dark tiles, e.g. 20+. Leave empty to hide the counter; the intro text then fills the row."),
    text("hero", "stat_after", "After", instructions="Pink tiles, e.g. 15"),
    text("hero", "stat_caption", "Caption"),
 ]),
 "page-hero": ("Page hero", "Opens a subpage: optional split-flap board, eyebrow, page headline, intro and buttons.", "cover-image", None, [
    text("page_hero", "board_tiles", "Board tiles (optional)", instructions="One row of 12 split-flap tiles above the headline, usually spelling the eyebrow, e.g. FOR [pink] CLIENTS [blue]. Color names in brackets are blank tiles. When set, the eyebrow is hidden visually but still read by screen readers."),
    text("page_hero", "eyebrow", "Eyebrow", instructions="Small label above the headline, e.g. For clients."),
    text("page_hero", "heading", "Headline", required=1, instructions="The page's main heading (h1)."),
    area("page_hero", "lede", "Intro"),
    link("page_hero", "primary_link", "Button", instructions="Pink pill button. Link to #section-anchor to jump down the page."),
    link("page_hero", "secondary_link", "Secondary link"),
 ]),
 "section": ("Section", "A full-width band with an optional headline. Add card grids, stats, quotes and more inside it.", "align-wide", None, [
    select("section", "background", "Background", {"paper": "Warm paper", "white": "White band", "dark": "Dark band"},
           default_value="white", instructions="White and dark bands run edge to edge; warm paper blends into the page."),
    select("section", "space_above", "Space above", {"default": "Default", "reduced": "Reduced", "none": "None"},
           default_value="default", instructions="Use Reduced for the first section after the hero. A dark band always meets a white or dark band next to it directly, with no space between."),
    text("section", "eyebrow", "Eyebrow", instructions="Small label above the headline."),
    text("section", "heading", "Headline", instructions="Leave empty for a section without a visible headline, like one that opens with a split-flap board."),
    area("section", "lede", "Intro", instructions="Optional. Shown to the right of the headline on desktop."),
 ]),
 "card-grid": ("Card grid", "A row of cards with a title and description, optionally with color tiles and links.", "grid-view", "fsg/section", [
    text("card_grid", "label", "Label", instructions="Optional small label above the cards, e.g. Case studies."),
    select("card_grid", "columns", "Cards per row", {"2": "2", "3": "3", "4": "4"}, default_value="3", instructions="On desktop. Cards stack on mobile."),
    tf("card_grid", "tiles", "Color tiles", "Show a color tile above each card"),
    tf("card_grid", "ordered", "Steps", "These cards are steps in order", instructions="Marks the cards up as an ordered list for screen readers. Looks the same."),
    tf("card_grid", "numbered", "Step numbers", "Show 01, 02, 03 above each title"),
    repeater("card_grid", "cards", "Cards", [
        text("x", "title", "Title", required=1),
        area("x", "body", "Description", rows=4, instructions="Press Enter to start a new line, e.g. before \"Recent work\"."),
        select("x", "color", "Tile color", COLORS, default_value="pink", instructions="Used when color tiles are on."),
        link("x", "link", "Link", instructions="Optional. Leave the link text empty to show “Learn more”."),
        text("x", "anchor", "Anchor", instructions="Optional. Lets other pages link straight to this card, e.g. embedded-talent → /for-clients/#embedded-talent. Lowercase letters, numbers and hyphens."),
    ], "Add card", "title"),
    text("card_grid", "note", "Closing line", instructions="Optional. A sentence under the cards."),
 ]),
 "results": ("Results", "Result cards, one per service: a label, a split-flap headline and one short line. Two to a row, or three when there are exactly three.", "awards", "fsg/section", [
    repeater("results", "cards", "Cards", [
        text("x", "label", "Label", required=1, instructions="The service, e.g. Embedded recruiting. Shown in small capitals."),
        text("x", "headline", "Headline", required=1, maxlength=24,
             instructions="Numbers: one tile per character, with the result in {curly braces} to make it pink, e.g. {12} or 20+ → {15}. Words: black letter tiles on a rectangular board, with colored tiles added between words and at row ends, e.g. GOING GLOBAL. Keep each word to 7 letters or fewer so every board keeps large tiles."),
        text("x", "caption", "Line", required=1, instructions="One short line under the tiles, ideally 8 words or fewer."),
    ], "Add card", "label"),
    link("results", "link", "Link", instructions="Optional, under the cards, e.g. See more results → /for-clients/#results"),
 ]),
 "stats": ("Stats", "Split-flap numbers with captions, two per row. They animate when scrolled into view.", "chart-bar", "fsg/section", [
    repeater("stats", "stats", "Stats", [
        text("x", "before", "Number", required=1, instructions="e.g. 20+"),
        text("x", "after", "Becomes", instructions="Optional, e.g. 15"),
        tf("x", "highlight", "Pink", "Pink tiles", instructions="Use pink for the last number."),
        text("x", "caption", "Caption", required=1),
    ], "Add stat", "caption"),
 ]),
 "quote": ("Quote", "A partner quote on a warm card with the brandmark watermark.", "format-quote", "fsg/section", [
    text("quote", "eyebrow", "Eyebrow"),
    area("quote", "quote", "Quote", rows=4, required=1, instructions="Without quotation marks; they're added for you."),
    text("quote", "attribution", "Attribution", instructions="Without the dash; an en dash is added for you."),
 ]),
 "list-card": ("List card", "A white card with a short intro and a list of areas, three per row.", "list-view", "fsg/section", [
    text("list_card", "label", "Label"),
    area("list_card", "intro", "Intro", rows=2),
    repeater("list_card", "items", "Items", [text("x", "title", "Title", required=1), text("x", "detail", "Detail")], "Add item", "title"),
    text("list_card", "note", "Closing line"),
 ]),
 "board": ("Split-flap board", "A 12-column split-flap headline that animates when scrolled into view.", "editor-textcolor", "fsg/section", [
    text("board", "heading", "Headline (read by screen readers)", required=1,
         instructions="Screen readers read this instead of the tiles, so keep it in sync with the board."),
    text("board", "tiles", "Board tiles", required=1, instructions=BOARD_HELP),
 ]),
 "contact-form": ("Form", "Intro and email address beside a Fluent Forms form (Contact or Talent Intake).", "email", "fsg/section", [
    select("contact_form", "form", "Form", {}, instructions="Which Fluent Forms form to show. Defaults to the Contact form."),
    area("contact_form", "intro", "Intro", rows=3),
    email("contact_form", "email", "Email address", instructions="Optional. Shown under the intro."),
    link("contact_form", "after_link", "Link under the form", instructions="Optional, e.g. “Not ready to apply? Get in touch.”"),
 ]),
 "faq": ("FAQ", "Questions and answers that open and close.", "editor-help", "fsg/section", [
    repeater("faq", "items", "Questions", [
        text("x", "question", "Question", required=1),
        wysiwyg("x", "answer", "Answer", required=1),
    ], "Add question", "question"),
 ]),
 "cta": ("Call to action", "A short intro and a pink button.", "megaphone", "fsg/section", [
    area("cta", "intro", "Intro", rows=3),
    link("cta", "link", "Button", required=1),
 ]),
}
os.makedirs(f"{THEME}/acf-json", exist_ok=True)
current = {"group_fsg_" + k.replace("-", "_") + ".json" for k in groups}
for f in os.listdir(f"{THEME}/acf-json"):
    if f.startswith("group_fsg_") and f not in current:
        os.remove(f"{THEME}/acf-json/{f}")
CHILDREN = [f"fsg/{k}" for k, v in groups.items() if v[3] == "fsg/section"]
for slug, (title, desc, icon, parent, fields) in groups.items():
    gkey = "group_fsg_" + slug.replace("-", "_")
    group = {"key": gkey, "title": f"Block: {title}", "fields": fields,
             "location": [[{"param": "block", "operator": "==", "value": f"fsg/{slug}"}]],
             "menu_order": 0, "position": "normal", "style": "default", "label_placement": "top",
             "instruction_placement": "label", "hide_on_screen": "", "active": True,
             "description": f"Fields for the fsg/{slug} block.", "show_in_rest": 0, "modified": MOD}
    path = f"{THEME}/acf-json/{gkey}.json"
    if os.path.exists(path):
        old = json.load(open(path))
        if {k: v for k, v in old.items() if k != "modified"} == {k: v for k, v in group.items() if k != "modified"}:
            group["modified"] = old.get("modified", MOD)  # unchanged: keep timestamp so diffs stay clean
    open(path, "w").write(json.dumps(group, indent=4, ensure_ascii=False) + "\n")
    os.makedirs(f"{THEME}/blocks/{slug}", exist_ok=True)
    bj = {"$schema": "https://schemas.wp.org/trunk/block.json", "apiVersion": 3,
          "name": f"fsg/{slug}", "title": title, "description": desc, "category": "fsg", "icon": icon,
          "keywords": ["fsg"] + KEYWORDS.get(slug, []), "textdomain": "fsg",
          "acf": {"mode": "preview", "renderTemplate": "render.php", "blockVersion": 3}}
    if parent:
        bj["parent"] = [parent]
        bj["supports"] = {"anchor": True, "html": False, "customClassName": True}
    else:
        bj["supports"] = {"align": ["full"], "anchor": True, "html": False, "customClassName": True}
        bj["attributes"] = {"align": {"type": "string", "default": "full"}}
    if slug == "hero": bj["supports"]["multiple"] = False
    if slug == "section":
        bj["supports"]["jsx"] = True
        bj["allowedBlocks"] = CHILDREN
    open(f"{THEME}/blocks/{slug}/block.json", "w").write(json.dumps(bj, indent="\t", ensure_ascii=False) + "\n")
print("ok", CHILDREN)
