# BO1 / Brooms Online / BOC

First Harry Potter quidditch game (~2005-2008) by Stew. Flash/ActionScript 2 + PHP + MySQL. Recovered from old HDDs in Feb 2026.

NOT to be confused with:
- **BO2** - The better-graphics quidditch game (separate project)
- **BO3 / potter-bo** - The expanded website with many mini-games (separate project)

## Overview

In 2006 Stew became addicted to a game called Broomsticks and recreated it as an online version. A simple 2D quidditch game played from a side-scroller perspective where you fly back and forth with a quaffle trying to bring it to your opponent's hoop. It grew into a website with several mini-games, character progression, money, and shops. The community formed quidditch teams with Hogwarts house rivalries (Hufflepuff, Ravenclaw, Slytherin, Gryffindor).

## Tech Stack

- **Client**: Flash/ActionScript 2 (Flash 8/9 era)
- **Web Server**: PHP 4/5 on shared hosting (lysle.net, later potter-bo.net)
- **Socket Server**: PHP socket servers running on a home Windows PC via WAMP, using No-IP dynamic DNS (`lysle.no-ip.org`)
- **Database**: MySQL - Database `lyslenet_bo` (25MB dump from 2014-08-08)

## Architecture

Split-server model:
1. **Web server** (shared hosting at lysle.net) - PHP + MySQL for accounts, character data, scores, forums, shop
2. **Socket server** (home PC) - PHP socket servers for real-time multiplayer quidditch, each game on its own port (9993-9999)
3. **Flash client** - Connected to web server via HTTP (LoadVars) for account ops, and to socket server via XMLSocket for real-time gameplay

The embedding PHP pages passed the socket server IP as a FlashVar so the Flash client knew where to connect.

## What's in This Repo

### flash-source/ - Flash Source Files
- `BOC quidditch (2010-12 Fixes to bludger version).fla` - Main quidditch game (latest FLA source)
- `BSO (2010 Fixes to Original Broomsticks WHY NO NPCS).fla` - Original "Broomsticks" predecessor
- `Retro BO2 (2010-12 version but no bludgers etc).fla` - Retro quidditch variant
- `BOC character.fla` / `BOC AS2 Character.fla` - Character creation/customization
- `BOC actions.as` - ActionScript source (30KB): character appearance, inventory, color mapping, team colors, animation

### flash-source/old/2008-laptop/ - 2008 Development Snapshot
Complete set of FLA + SWF pairs from the 2008 laptop:
- `BOC quidditch.fla` (12.3MB) - Quidditch game
- `BOC character.fla` - Character creation
- `BOC chat.fla` - Chat system
- `BOC shop.fla` - Shop interface
- `BOC banner.fla` / `BOC icon.fla` - Branding
- `BOC sideshooter.fla` - Sideshooter mini-game
- `BOC time turners.fla` - Time turners mini-game
- `BOC escape gringotts.fla` - Escape Gringotts mini-game
- `BOC potions.fla` - Potions mini-game
- `BOC falldown.fla` - Falldown mini-game
- `BOC register.fla` - Registration

### flash-source/old/ - Even Older Versions
- `BOC graphics.fla` - Graphics assets
- `BOC icon.fla` - Older icon
- `brooms online cartoon edition 1.fla` - Cartoon edition variant

### flash-source/more-bo/ - Additional Copies
- `BOC character.fla/.swf`, `BOC sideshooter.fla/.swf`, `BOC time turners.fla/.swf`, `BOC actions.as`

### old/webserver-2007/ - 2007 Game Server (Dev)
PHP embedding pages + compiled SWFs from the 2007 dev server (IP 192.168.1.95):

**PHP endpoints:**
- `bo.php` - Loads Flash game (finds highest version `bo N.swf`)
- `boc.php` - Chat/interface loader
- `boc chat.php` / `boc chatW.php` - Chat functionality
- `boc welcome.php` - Welcome page
- `boc shop.php` - Shop interface
- `boc fd.php` / `boc fd scores.php` - Falldown game + high scores
- `boCheckUsername.php` - Login/username validation (calls `newBuild.php` on lysle.net)
- `boChangeAccount.php` - Account creation/updates (calls `newBuild_updateAccount.php` on lysle.net)

**Compiled SWFs (no FLA source for these):**
- `bo 168.swf` - Original BO1 quidditch (v168, Dec 2006)
- `boc 113.swf` - BOC quidditch (v113, Aug 2007)
- `boc chatW 1/2/3.swf` - Chat window modules
- `boc fd 3.swf` - Falldown game
- `boc shop 1.swf` - Shop
- `boc welcome 1.swf` - Welcome screen
- `BO Music 7.swf` / `bo music.swf` - Music player
- `BO extra 1.swf` - Extra content (tiny)

**Note:** These PHP files reference `worgHeader.php` (shared include with DB connection + register_globals emulation) which is NOT in this repo but IS on the HDD.

### bo1-website-with-snoopy-following-2006/ - 2006 Forum/Discussion Board
Complete PHP discussion board with Snoopy-style following animation:
- `header-PHPFunctions.php` - Database functions (connects to `xanthian_boardDB`)
- `header-Main.php` - Main page header
- `header-JavaFunctions.php` - Client-side utilities
- `discussion-*.php` - Forum discussion pages (view, create, reply, edit)
- `brooms-*.php` - Forum thread pages
- `graphics/smilies/` - 30+ emoticon GIFs
- `graphics/avatars/` - User profile avatars

### assets/
- `sprites/` - 16 quidditch game sprites (bludger, quaffle, snitch x3, rings x2, players 1-7, brooms)
- `audio/` - 8 BO game audio files (.au format)
- `hp-audio/` - 12 Harry Potter MP3s (dementors, dumbledore, grawp, hermione, etc.)

### sql/
- `lyslenet_bo-2014-08-08.sql` - Full MySQL database dump (25.4MB)
  - `BSO` table - Main player data (username, house, scores for 13 mini-games, xp, money, inventory, appearance, etc.)
  - `accounts` table - Account credentials
  - `hs_fd` - Falldown high scores
  - `xo_profiles` - User profiles
  - `xo_accessLog` - Login logging
  - Forum tables (`xo_[boardname]_tableList`, `xo_[boardname]_posts`)

### Other
- `website-2011-bo/index.php` - Redirect stub ("Brooms Online has moved!" -> potter-bo.net)
- `website-2014/` - Empty (2014 website never recovered)
- `old/bo1-website-with-snoopy-following-2006/` - Duplicate of the forum (archived copy)

## What's on the HDD (Not Yet Copied)

The attached HDD at `/Volumes/LYSLE.OUTLOOK.COM.1/` contains additional BO1 files not yet in this repo:

### CRITICAL: Socket Servers (Multiplayer Game Logic)
**`/Volumes/LYSLE.OUTLOOK.COM.1/Projects/Website Game Server/flash/`**
- `9993boQuidditch.php` (7KB) - **THE quidditch multiplayer socket server** (port 9993). Handles quaffle pickup, scoring, throwing, knocking, NPC management, game host assignment.
- `9995bo.php` (7KB) - General BO socket server (port 9995)
- `9995boChat.php` (2KB) - Chat socket server
- `9997boOldVersion.php` (12KB) - Older version with different protocol (space-delimited vs pipe-delimited). Largest server file - likely most complete logic.
- `9993boQuidditch.php.bak` - Backup
- `testsocket.php` - Test socket server
- Also has `Readme.txt`, WAMP stack, No-IP DUC client, zcron task scheduler

**Also backed up at:** `/Volumes/LYSLE.OUTLOOK.COM.1/Projects/Website Backups/2009 Website Backup/servers/`
- Same socket servers + `.bak` versions (earlier Aug 2007 copies)

### CRITICAL: Full BO1 Website PHP
**`/Volumes/LYSLE.OUTLOOK.COM.1/Projects/Website Backups/2009 Website Backup/BO2/`**
(Misleading folder name - this IS BO1, not BO2)
- `index.php` - Homepage: "a 2D quidditch flash game, played from a side-scroller perspective"
- `header.php` - Title: "Brooms Online - Multiplayer Online Quidditch"
- `header-PHPFunctions.php` (22KB) - Full shared PHP functions
- `newBuild.php` - Account validation/migration endpoint (called by webserver-2007)
- `newBuild_updateAccount.php` - Account sync endpoint
- `list.php` - Player list
- `instructions.php` - Game instructions
- `knownBugs.php` - Known bugs
- `updates.php` (26KB) - Full update log
- `info.php`, `links.php`, `screenies.php`, `screens.php`
- `mail.php`, `mailSubmit.php` - Mail system
- `accountEdit.php` - Account editing
- `npcProfiles.php` - NPC profiles
- `emoteList.php`, `secretPage.php`
- `cookies.php`, `logOut.php`
- `board/` - Forum files (`brooms-*.php`, `discussion-*.php`)
- Mario sub-game files (`mario.php`, `marioCreateAccount.php`, etc.)

### Shared Include Files
- `worgHeader.php` - Found in multiple locations on HDD (e.g., `hdd-recovery/2007 home webserver/`). Contains register_globals emulation + includes `GLOBALFUNCTIONS.php`.
- `GLOBALFUNCTIONS.php` - The actual shared utility functions (not yet located, may be in the 2009 backup)

### Compiled SWFs (2011 Full Backup)
**`/Volumes/LYSLE.OUTLOOK.COM.1/Projects/Website Backups/Full Website Backup 11-23-2011 (before transfer away from hostMDS)/flash/`**
- `Brooms Online.swf` - The BO1 compiled game
- `BOC quidditch.swf` - BOC quidditch
- `BOC retro quidditch.swf` - Retro variant
- `BOC character.swf`, `BOC chat.swf`, `BOC shop.swf`, `BOC icon.swf`, `BOC banner.swf`, `BOC register.swf`
- `BOC sideshooter.swf`, `BOC escape gringotts.swf`, `BOC falldown.swf`, `BOC potions.swf`, `BOC time turners.swf`

## Game Features (from database + code analysis)

### Mini-Games (scores tracked in BSO table)
Quidditch (main), Falldown, Sideshooter, Dumbledore's Day, Death Dodger, Ron's Dream, Hang Harry, Horcrux Hunt, Snake, Flight, Escape Gringotts, Potions, Time Turners

### Game Mechanics
- Character customization (34 appearance elements encoded as appearance string)
- Hogwarts house teams (Hufflepuff, Ravenclaw, Slytherin, Gryffindor)
- XP and money/currency system
- Inventory and equipped items
- Shop system
- Auction house
- In-game chat with emoticons
- High score leaderboards
- NPC bots (managed by game host client)

### Multiplayer Protocol
- Flash XMLSocket connection to PHP socket server
- Pipe-delimited packet format (`|` separator) in newer versions
- Space-delimited in older versions
- One client designated as `gameHost` (peer-authoritative model for NPC management)
- Commands: quaffle pickup/throw/knock/drop, scoring, match management, kick, chat

## Database Connection Details (Historical)

```
Host: localhost
User: xanthian
Password: supaworm
Databases: xanthian_xo (game), xanthian_boardDB (forum)
```

## Server Address History

1. **2006-2007 dev**: `192.168.1.95` (local network)
2. **2007-2008 production**: `lysle.net`
3. **2010+ production**: `lysle.no-ip.org` (dynamic DNS from home server)
4. **2011+**: Migrated to `potter-bo.net`

## Recovery TODO

Files still on HDD that should be copied into this repo:
- [ ] Socket servers from `Projects/Website Game Server/flash/` (9993boQuidditch.php, 9995bo.php, 9995boChat.php, 9997boOldVersion.php)
- [ ] Full BO1 website from `Projects/Website Backups/2009 Website Backup/BO2/` (39 PHP files including newBuild.php, index.php, header.php, updates.php)
- [ ] `worgHeader.php` from `hdd-recovery/2007 home webserver/` (or similar path)
- [ ] `GLOBALFUNCTIONS.php` (referenced by worgHeader.php, needs to be located)
- [ ] 2011 compiled SWFs from `Projects/Website Backups/Full Website Backup 11-23-2011.../flash/`
- [ ] `Website Game Server/Readme.txt` (server setup instructions)
