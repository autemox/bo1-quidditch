# Brooms Online (BO1) - The Original Quidditch Game

A 2D multiplayer online quidditch game played from a side-scroller perspective, built in Flash/ActionScript 2 with PHP and MySQL. Created by Stew ("Wormy") in 2006, recovered from old hard drives in February 2026.

## Origins

In 2006, Stew got hooked on a simple Flash game called [Broomsticks](http://brighton.ncsa.uiuc.edu/~prajlich/) by Paul Rajlich and decided to rebuild it as an online multiplayer experience. Work on the networking and chat prototypes began as early as **July 2005**, with the game itself launching on **August 13, 2006** as "Broomsticks Online" (BSO), hosted on xanthians.com.

What started as a basic fly-and-score quidditch game rapidly grew through daily updates throughout August-December 2006:

- **Aug 13-14**: First playable version - fly around, pick up quaffle, score goals, chat
- **Aug 16-17**: Bludgers added
- **Aug 19-20**: Snitch added, sound effects
- **Aug 22**: Positions (keeper, beater, seeker, chaser) with unique abilities
- **Aug 29**: Vector graphics replaced the original sprites
- **Sep 1**: Full website with account customization, XP system, broomstick tiers
- **Sep 29**: NPC/bot AI added so you could play solo
- **Oct 1-6**: WASD + mouse controls, targeting system, passing
- **Nov 12-20**: Spell system (Stupefy, Accio, Engorgio, Impervius) and position-specific abilities
- **Dec 15**: Key remapping

The game was renamed to **BOC** (Brooms Online Cartoon edition) in 2007, got a proper website with forums, a discussion board, player list, mail system, and emote list. Bludgers were re-added in August 2007 after a rewrite. The site later moved from xanthians.com to lysle.net, and eventually to potter-bo.net.

The community formed Hogwarts house teams (Gryffindor, Hufflepuff, Ravenclaw, Slytherin) and the project grew into two successors:
- **BO2** - A better-graphics version of the quidditch game
- **BO3 / Potter-BO** - A full Harry Potter website with 13+ mini-games, shops, potions, auction house, and character progression

This repo contains only BO1, the original.

## How It Worked

The game ran on a split-server architecture:

1. **Web server** (shared hosting at lysle.net) - PHP + MySQL handled accounts, character data, high scores, forums, and the shop
2. **Socket server** (Stew's home Windows PC) - PHP socket servers provided real-time multiplayer, each game running on its own port (quidditch on port 9993). Used No-IP dynamic DNS (`lysle.no-ip.org`) to stay reachable
3. **Flash client** - Connected to both servers. HTTP requests (LoadVars) for account operations, XMLSocket for real-time gameplay with pipe-delimited packets

One player's client was silently designated "game host" and ran the NPC/bludger/snitch AI, forwarding updates to the server for all players.

## What's Here

- `flash-source/` - FLA source files for the quidditch game, character creator, chat, shop, and mini-games (2007-2010 versions)
- `assets/sprites/` - Original game sprites (quaffle, bludger, snitch, players, rings, brooms)
- `assets/audio/` - Game sound effects (.au) and Harry Potter MP3s
- `bo1-website-with-snoopy-following-2006/` - The 2006 forum/discussion board PHP source
- `old/webserver-2007/` - 2007 dev server PHP + compiled SWFs
- `sql/lyslenet_bo-2014-08-08.sql` - Full MySQL database dump (25MB) with all player data through 2014

See [CLAUDE.md](CLAUDE.md) for detailed file inventory and what's still on the recovery HDD.

## TODO

- [ ] Copy missing files from recovery HDD into this repo:
  - [ ] Socket servers (`9993boQuidditch.php` etc.) - the actual multiplayer game logic
  - [ ] Full BO1 website (39 PHP files from `2009 Website Backup/BO2/`)
  - [ ] `worgHeader.php` and `GLOBALFUNCTIONS.php` shared includes
  - [ ] 2011 compiled SWFs (complete set)
- [ ] Organize and deduplicate files (multiple copies of some FLAs/SWFs across directories)
- [ ] Get the Flash game running again:
  - [ ] Set up a local PHP + MySQL environment
  - [ ] Import the SQL dump
  - [ ] Adapt the PHP socket server to run locally
  - [ ] Run the SWF in a Flash emulator (Ruffle or similar)
  - [ ] Update hardcoded server addresses (lysle.net, lysle.no-ip.org, 192.168.1.95) to localhost
- [ ] Consider a modern port/remake preserving the original gameplay
