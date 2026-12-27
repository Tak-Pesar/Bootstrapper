[Overview](../../README.md) / [Layers](../../layers.md) / Layer 130

# Layer 130

Compared with layer 129

* Date : 2021-07-05
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/7f00065bd84cbc61571e218e45dd2a4c834105ef/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 129](../../layer/129/README.md)
* Next : [Layer 131](../../layer/131/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/130/](https://tl.liveproto.dev/layer/130/)

## Methods `+4 ~2`

### Added 4

```diff
+ bots.getBotCommands#e34c0dd6 scope:BotCommandScope lang_code:string = Vector<BotCommand>;
+ bots.resetBotCommands#3d8de0f9 scope:BotCommandScope lang_code:string = Bool;
+ stickers.checkShortName#284b3639 short_name:string = Bool;
+ stickers.suggestShortName#4dafc503 title:string = stickers.SuggestedShortName;
```

[`bots.getBotCommands`](../../method/bots.getBotCommands/README.md) , [`bots.resetBotCommands`](../../method/bots.resetBotCommands/README.md) , [`stickers.checkShortName`](../../method/stickers.checkShortName/README.md) , [`stickers.suggestShortName`](../../method/stickers.suggestShortName/README.md)

### Changed 2

```diff
- bots.setBotCommands#805d46f6 commands:Vector<BotCommand> = Bool;
+ bots.setBotCommands#517165a scope:BotCommandScope lang_code:string commands:Vector<BotCommand> = Bool;
- stickers.createStickerSet#f1036780 flags:# masks:flags.0?true animated:flags.1?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> = messages.StickerSet;
+ stickers.createStickerSet#9021ab67 flags:# masks:flags.0?true animated:flags.1?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> software:flags.3?string = messages.StickerSet;
```

[`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md)

## Constructors `+8 ~2`

### Added 8

```diff
+ botCommandScopeChatAdmins#b9aa606a = BotCommandScope;
+ botCommandScopeChats#6fe1a881 = BotCommandScope;
+ botCommandScopeDefault#2f6cb2ab = BotCommandScope;
+ botCommandScopePeer#db9d897d peer:InputPeer = BotCommandScope;
+ botCommandScopePeerAdmins#3fd863d1 peer:InputPeer = BotCommandScope;
+ botCommandScopePeerUser#a1321f3 peer:InputPeer user_id:InputUser = BotCommandScope;
+ botCommandScopeUsers#3c4f04d8 = BotCommandScope;
+ stickers.suggestedShortName#85fea03f short_name:string = stickers.SuggestedShortName;
```

[`botCommandScopeChatAdmins`](../../constructor/botCommandScopeChatAdmins/README.md) , [`botCommandScopeChats`](../../constructor/botCommandScopeChats/README.md) , [`botCommandScopeDefault`](../../constructor/botCommandScopeDefault/README.md) , [`botCommandScopePeer`](../../constructor/botCommandScopePeer/README.md) , [`botCommandScopePeerAdmins`](../../constructor/botCommandScopePeerAdmins/README.md) , [`botCommandScopePeerUser`](../../constructor/botCommandScopePeerUser/README.md) , [`botCommandScopeUsers`](../../constructor/botCommandScopeUsers/README.md) , [`stickers.suggestedShortName`](../../constructor/stickers.suggestedShortName/README.md)

### Changed 2

```diff
- replyKeyboardForceReply#f4108aa0 flags:# single_use:flags.1?true selective:flags.2?true = ReplyMarkup;
+ replyKeyboardForceReply#86b40b08 flags:# single_use:flags.1?true selective:flags.2?true placeholder:flags.3?string = ReplyMarkup;
- replyKeyboardMarkup#3502758c flags:# resize:flags.0?true single_use:flags.1?true selective:flags.2?true rows:Vector<KeyboardButtonRow> = ReplyMarkup;
+ replyKeyboardMarkup#85dd99d1 flags:# resize:flags.0?true single_use:flags.1?true selective:flags.2?true rows:Vector<KeyboardButtonRow> placeholder:flags.3?string = ReplyMarkup;
```

[`replyKeyboardForceReply`](../../constructor/replyKeyboardForceReply/README.md) , [`replyKeyboardMarkup`](../../constructor/replyKeyboardMarkup/README.md)

## Types `+2`

### Added 2

[`BotCommandScope`](../../type/BotCommandScope/README.md) , [`stickers.SuggestedShortName`](../../type/stickers.SuggestedShortName/README.md)
