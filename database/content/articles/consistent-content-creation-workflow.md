Creating consistent content isn’t about motivation—it’s about removing friction. The biggest reason creators miss deadlines, burn out, or abandon series mid-way isn’t lack of ideas or skill. It’s that their *creator workflow* is reactive: editing in whatever app is open, saving files to Desktop, renaming clips “final_v3_really_final.mov”, and scrambling to export before a platform’s algorithm “punishes” late posts.

This guide solves one concrete problem: **how to ship one polished, on-brand short-form video every week—without reinventing the process each time**. No subscriptions. No over-engineering. Just a repeatable, file-based system you can set up in under 90 minutes using free tools (DaVinci Resolve, Canva, OBS, Shotcut) and plain folders.

We’ll build a lightweight, folder-driven workflow—no project management apps, no Notion templates you’ll abandon by Tuesday. Everything lives in your file system, versioned, named, and structured so you can pick up where you left off—even after a three-day break.

---

## Why “Consistency” Fails (and What Actually Works)

Most creators try to fix inconsistency with discipline (“I’ll just post every Tuesday!”) or tools (“I’ll use Trello + Zapier + Airtable!”). Neither works long-term.

Discipline fails because energy fluctuates. Tools fail because they add layers of maintenance: updating boards, syncing calendars, learning new UIs.

What *does* work is **reducing decision fatigue at the file level**:  
- Where do raw clips go? → One fixed folder.  
- Where does the current edit live? → One fixed `.drp` file, always named the same way.  
- Where do captions go? → A `/captions/` subfolder, with `.srt` files named to match clips.  

When the location and naming are automatic, your brain stops asking “Where is this?” and starts asking “What’s next?”

---

## Step 1: Set Up Your Core Folder Structure (5 Minutes)

Create this exact hierarchy in your main projects drive (e.g., `D:/Content/` or `~/Documents/Content/`). Use these exact names—no variations.

```
Content/
├── 00_Templates/          ← reusable assets (logos, LUTs, lower thirds)
├── 01_Projects/
│   └── [YYYY-MM-DD]_[Topic]/   ← e.g., "2024-06-12_SoundDesignTips"
│       ├── 00_Raw/            ← all camera/mic recordings, unedited
│       ├── 01_Edit/           ← DaVinci Resolve project (.drp), timeline exports
│       ├── 02_Assets/         ← music, SFX, stock footage (organized by license)
│       ├── 03_Export/         ← final MP4s (with date/version tags)
│       └── captions/          ← .srt files, named like "00_Raw/clip_01.mov.srt"
├── 02_Archive/              ← completed projects older than 6 months
└── README.md                ← 3-line note: “Current week’s folder = [link]”
```

✅ **Why this works**:  
- `00_` prefixes force alphabetical sorting—projects appear in chronological order.  
- No spaces or special characters in folder names—avoids bugs in DaVinci, FFmpeg, or batch scripts.  
- `captions/` lives *inside* the project folder—not in some global repo—so subtitles never get orphaned.

> 💡 Pro tip: In macOS or Windows, right-click → “New Shortcut” (or “Make Alias”) to pin your active project folder to your desktop or taskbar.

---

## Step 2: Standardize File Naming *Before* You Record

Every clip, audio file, and graphic must follow this pattern *before import*:

```
[ProjectID]_[Take]_[Desc].[ext]  
→ e.g., "2024-06-12_SoundDesignTips_T01_Voiceover.wav"  
→ e.g., "2024-06-12_SoundDesignTips_T02_B-Roll_CoffeeShop.mp4"
```

- `[ProjectID]`: Always matches the parent folder name (e.g., `2024-06-12_SoundDesignTips`).  
- `[Take]`: `T01`, `T02`, etc.—increment per take, *not* per day or scene.  
- `[Desc]`: Max 3 words, lowercase, hyphen-separated (`voiceover`, `b-roll-coffeeshop`, `screen-recording-logic-pro`).  

❌ Never use: `IMG_4829.MOV`, `audio-final-edit-maybe.mp3`, `Screen Shot 2024-06-12 at 10.22.34 AM.png`.

> ⚠️ If you record on mobile: Use **Open Camera (Android)** or **Filmic Pro (iOS)**—both let you set custom filename prefixes. Skip default camera apps entirely.

---

## Step 3: Lock Down Your Editing Environment

You don’t need 12 tracks and 47 plugins. You need four locked-in settings—and nothing else.

### In DaVinci Resolve (Free):
| Setting | Value | Why |
|---------|--------|-----|
| Timeline resolution | 1080x1920 (9:16) | Matches TikTok/Reels feed; avoids cropping surprises |
| Playback cache format | DNxHR LB (8-bit) | Fastest decode on mid-tier laptops; no GPU strain |
| Default render format | H.264, MP4, 100 Mbps bitrate | Crisp for 60s shorts; small enough to email or upload directly |
| Auto-save interval | Every 3 minutes | Prevents full loss if crash occurs |

### In OBS (for screen/audio capture):
- Audio monitoring: **Disabled** (prevents echo loops)  
- Video encoder: **Hardware (NVENC/AMD HW H.264)** — not x264  
- Recording path: Set to your project’s `00_Raw/` folder *before* starting  
- Filename format: `{date}-{time}-{projectid}` (set in Settings > Output > Recording)

✅ Do this *once*. Then duplicate the OBS profile for future projects—don’t reconfigure from scratch.

---

## Step 4: Batch Caption & Export in <2 Minutes

No manual typing. No dragging into CapCut.

### Use FFmpeg (free, command-line—but we’ll give you the exact pasteable command):

1. Install [FFmpeg](https://ffmpeg.org/download.html) (takes 60 seconds).  
2. Open Terminal (macOS/Linux) or Command Prompt (Windows).  
3. Navigate to your project’s `01_Edit/` folder:  
   ```bash
   cd /path/to/Content/01_Projects/2024-06-12_SoundDesignTips/01_Edit/
   ```  
4. Paste and run:  
   ```bash
   ffmpeg -i "master_timeline.mp4" -vf "subtitles=../captions/master_timeline.mp4.srt:force_style='FontName=Inter,FontSize=44,PrimaryColour=&HFFFFFF&,OutlineColour=&H000000&,BorderStyle=4'" -c:a copy "export_2024-06-12_SoundDesignTips.mp4"
   ```

That one line:  
- Reads your `master_timeline.mp4`  
- Burns in captions from `../captions/master_timeline.mp4.srt`  
- Uses clean, readable Inter font (download [Inter Bold](https://rsms.me/inter/) and install system-wide)  
- Keeps original audio untouched (`-c:a copy`)  
- Outputs to `03_Export/` with a predictable name  

> 📌 Save this as a `.bat` (Windows) or `.sh` (macOS/Linux) file inside `01_Edit/` called `caption-and-export.sh`. Double-click it—done.

---

## Step 5: Weekly Review & Reset (10 Minutes Every Monday)

Consistency isn’t daily—it’s *weekly rhythm*. Do this every Monday morning:

1. Open `Content/01_Projects/`  
2. Rename last week’s folder from `2024-06-05_...` → `ARCHIVED_2024-06-05_...`  
3. Duplicate the `ARCHIVED_...` folder, rename to `2024-06-12_YourNextTopic`  
4. Delete everything inside `00_Raw/`, `01_Edit/`, and `captions/` (keep folder structure)  
5. Update `README.md` with link to new folder  
6. Open DaVinci → “Open Project” → navigate to `01_Edit/` → open `project.drp`

That’s it. You’ve pre-built next week’s skeleton—no setup, no decisions.

---

## Common Mistakes That Break the Workflow

- **Using cloud sync (Dropbox/Google Drive) as your active project folder**  
  → Resolve and OBS choke on latency and file-locking. Keep active projects on local SSD only. Sync *only* the `03_Export/` folder.

- **Saving edits directly to Desktop or Downloads**  
  → Creates orphaned files. If your laptop dies, you lose the edit *and* the link to raws.

- **Editing audio in Audacity *after* syncing in Resolve**  
  → Breaks timecode. Record clean audio *first*, then sync *once* in Resolve using audio waveform matching.

- **Naming exports “v1”, “v2”, “FINAL_FINAL”**  
  → Use dates: `export_2024-06-12_v1.mp4`, `export_2024-06-12_v2.mp4`. Chronological sorting beats mental version tracking.

- **Storing fonts, LUTs, or templates outside `00_Templates/`**  
  → They vanish when you move the project. If it’s reused, it belongs in `00_Templates/`.

---

## Conclusion / Next Steps

You now have a creator workflow that scales *down*, not up: fewer decisions, zero recurring setup, and total file ownership. It doesn’t require buying anything—or even learning a new app. It’s just folders, names, and one reliable export command.

**Do this today**:  
1. Build the folder structure (Step 1)  
2. Name your next 3 raw clips using the `[ProjectID]_[Take]_[Desc]` rule (Step 2)  
3. Paste the FFmpeg caption command into a `.sh` file (Step 4)  

Then post your first video using it. Tag yourself—you’ll feel the difference immediately.

Once it’s running, add *one* thing: a shared Google Sheet titled “Content Calendar” with three columns—Date, Topic, Status (Draft / Filming / Edit / Export / Posted). Update it *only* when you move a file between folders. No extra apps. No reminders. Just truth.

---

## FAQ

**Q: Can I use this with CapCut or Premiere instead of DaVinci?**  
A: Yes—but only if you enforce the same folder rules and naming. CapCut lacks batch export scripting, so skip Step 4 and export manually. Premiere works, but disable auto-save to Creative Cloud (save locally to `01_Edit/`).

**Q: What if I shoot vertical *and* horizontal clips in one video?**  
A: Transcode all to 1080x1920 *before* editing. Use FFmpeg:  
`ffmpeg -i input.mp4 -vf "scale=-2:1920, pad=1080:1920:(ow-iw)/2:(oh-ih)/2, setsar=1" output.mp4`  
Run this on every non-9:16 clip and save to `00_Raw/`.

**Q: How do I handle team handoffs (e.g., editor gets raws from shooter)?**  
A: Share *only* the `00_Raw/` folder via WeTransfer or Syncthing. The editor creates their own `01_Edit/` and `captions/`. Never share `.drp` files across machines—they embed absolute paths.

**Q: Do I need to learn command line for FFmpeg?**  
A: No. Copy-paste the exact command in Step 4. Right-click → “Edit” the `.sh` file to change filenames. That’s all you’ll ever need to touch.

## Action Checklist

- [ ] Create the dated project folder with the standard subfolders
- [ ] Write the hook and one-sentence promise first
- [ ] Log asset filenames and licenses as you capture
- [ ] Lock audio before adding captions and graphics
- [ ] Run the pre-publish checklist, then archive
