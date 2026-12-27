[Overview](../../README.md) / [Layers](../../layers.md) / Layer 112

# Layer 112

Compared with layer 111

* Date : 2020-04-21
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/53df4d1b10b3674424b775125509f2aafef3fb48/Telegram/Resources/tl/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 111](../../layer/111/README.md)
* Next : [Layer 113](../../layer/113/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/112/](https://tl.liveproto.dev/layer/112/)

## Methods `+3 ~3`

### Added 3

```diff
+ bots.setBotCommands#805d46f6 commands:Vector<BotCommand> = Bool;
+ messages.getOldFeaturedStickers#5fe7025b offset:int limit:int hash:int = messages.FeaturedStickers;
+ stickers.setStickerSetThumb#9a364e30 stickerset:InputStickerSet thumb:InputDocument = messages.StickerSet;
```

[`bots.setBotCommands`](../../method/bots.setBotCommands/README.md) , [`messages.getOldFeaturedStickers`](../../method/messages.getOldFeaturedStickers/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

### Changed 3

```diff
- initConnection#785188b8 {X:Type} flags:# api_id:int device_model:string system_version:string app_version:string system_lang_code:string lang_pack:string lang_code:string proxy:flags.0?InputClientProxy query:!X = X;
+ initConnection#c1cd5ea9 {X:Type} flags:# api_id:int device_model:string system_version:string app_version:string system_lang_code:string lang_pack:string lang_code:string proxy:flags.0?InputClientProxy params:flags.1?JSONValue query:!X = X;
- stats.getBroadcastStats#ab42441a flags:# dark:flags.0?true channel:InputChannel = stats.BroadcastStats;
+ stats.getBroadcastStats#e6300dba flags:# dark:flags.0?true channel:InputChannel tz_offset:int = stats.BroadcastStats;
- stickers.createStickerSet#9bd86e6a flags:# masks:flags.0?true user_id:InputUser title:string short_name:string stickers:Vector<InputStickerSetItem> = messages.StickerSet;
+ stickers.createStickerSet#f1036780 flags:# masks:flags.0?true animated:flags.1?true user_id:InputUser title:string short_name:string thumb:flags.2?InputDocument stickers:Vector<InputStickerSetItem> = messages.StickerSet;
```

[`initConnection`](../../method/initConnection/README.md) , [`stats.getBroadcastStats`](../../method/stats.getBroadcastStats/README.md) , [`stickers.createStickerSet`](../../method/stickers.createStickerSet/README.md)

## Constructors `~8`

### Changed 8

```diff
- inputMediaDice#aeffa807 = InputMedia;
+ inputMediaDice#e66fbf7b emoticon:string = InputMedia;
- inputMediaPoll#abe9ca25 flags:# poll:Poll correct_answers:flags.0?Vector<bytes> = InputMedia;
+ inputMediaPoll#f94e5f1 flags:# poll:Poll correct_answers:flags.0?Vector<bytes> solution:flags.1?string solution_entities:flags.1?Vector<MessageEntity> = InputMedia;
- inputStickerSetDice#79e21a53 = InputStickerSet;
+ inputStickerSetDice#e67f520e emoticon:string = InputStickerSet;
- messageMediaDice#638fe46b value:int = MessageMedia;
+ messageMediaDice#3f7ee58b value:int emoticon:string = MessageMedia;
- messages.featuredStickers#f89d88e5 hash:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
+ messages.featuredStickers#b6abc341 hash:int count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
- messages.featuredStickersNotModified#4ede3cf = messages.FeaturedStickers;
+ messages.featuredStickersNotModified#c6dc0c66 count:int = messages.FeaturedStickers;
- poll#d5529d06 id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true question:string answers:Vector<PollAnswer> = Poll;
+ poll#86e18161 id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true question:string answers:Vector<PollAnswer> close_period:flags.4?int close_date:flags.5?int = Poll;
- pollResults#c87024a2 flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<int> = PollResults;
+ pollResults#badcc1a3 flags:# min:flags.0?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<int> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> = PollResults;
```

[`inputMediaDice`](../../constructor/inputMediaDice/README.md) , [`inputMediaPoll`](../../constructor/inputMediaPoll/README.md) , [`inputStickerSetDice`](../../constructor/inputStickerSetDice/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md) , [`messages.featuredStickers`](../../constructor/messages.featuredStickers/README.md) , [`messages.featuredStickersNotModified`](../../constructor/messages.featuredStickersNotModified/README.md) , [`poll`](../../constructor/poll/README.md) , [`pollResults`](../../constructor/pollResults/README.md)
