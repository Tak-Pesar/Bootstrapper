[Overview](../../README.md) / [Layers](../../layers.md) / Layer 221

# Layer 221

Compared with layer 220

* Date : 2025-12-29
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/a36a30ce01513ec44c27c1781939fd45f6de1c86/Telegram/SourceFiles/mtproto/scheme/api.tl)
* Files : `api.tl` , `mtproto.tl`
* Previous : [Layer 220](../../layer/220/README.md)
* Next : [Layer 222](../../layer/222/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/221/](https://tl.liveproto.dev/layer/221/)

## Methods `+2`

### Added 2

```diff
+ messages.getEmojiGameInfo#fb7e8ca7 = messages.EmojiGameInfo;
+ messages.summarizeText#9d4104e2 flags:# peer:InputPeer id:int to_lang:flags.0?string = TextWithEntities;
```

[`messages.getEmojiGameInfo`](../../method/messages.getEmojiGameInfo/README.md) , [`messages.summarizeText`](../../method/messages.summarizeText/README.md)

## Constructors `+6 ~2`

### Added 6

```diff
+ inputMediaStakeDice#f3a9244a game_hash:string ton_amount:long client_seed:bytes = InputMedia;
+ inputPasskeyCredentialFirebasePNV#5b1ccb28 pnv_token:string = InputPasskeyCredential;
+ messages.emojiGameDiceInfo#44e56023 flags:# game_hash:string prev_stake:long current_streak:int params:Vector<int> plays_left:flags.0?int = messages.EmojiGameInfo;
+ messages.emojiGameOutcome#da2ad647 seed:bytes stake_ton_amount:long ton_amount:long = messages.EmojiGameOutcome;
+ messages.emojiGameUnavailable#59e65335 = messages.EmojiGameInfo;
+ updateEmojiGameInfo#fb9c547a info:messages.EmojiGameInfo = Update;
```

[`inputMediaStakeDice`](../../constructor/inputMediaStakeDice/README.md) , [`messages.emojiGameDiceInfo`](../../constructor/messages.emojiGameDiceInfo/README.md) , [`messages.emojiGameOutcome`](../../constructor/messages.emojiGameOutcome/README.md) , [`messages.emojiGameUnavailable`](../../constructor/messages.emojiGameUnavailable/README.md) , [`updateEmojiGameInfo`](../../constructor/updateEmojiGameInfo/README.md)

### Changed 2

```diff
- message#b92f76cf flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true flags2:# offline:flags2.1?true video_processing_pending:flags2.4?true paid_suggested_post_stars:flags2.8?true paid_suggested_post_ton:flags2.9?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long via_business_bot_id:flags2.0?long reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int quick_reply_shortcut_id:flags.30?int effect:flags2.2?long factcheck:flags2.3?FactCheck report_delivery_until_date:flags2.5?int paid_message_stars:flags2.6?long suggested_post:flags2.7?SuggestedPost schedule_repeat_period:flags2.10?int = Message;
+ message#9cb490e9 flags:# out:flags.1?true mentioned:flags.4?true media_unread:flags.5?true silent:flags.13?true post:flags.14?true from_scheduled:flags.18?true legacy:flags.19?true edit_hide:flags.21?true pinned:flags.24?true noforwards:flags.26?true invert_media:flags.27?true flags2:# offline:flags2.1?true video_processing_pending:flags2.4?true paid_suggested_post_stars:flags2.8?true paid_suggested_post_ton:flags2.9?true id:int from_id:flags.8?Peer from_boosts_applied:flags.29?int peer_id:Peer saved_peer_id:flags.28?Peer fwd_from:flags.2?MessageFwdHeader via_bot_id:flags.11?long via_business_bot_id:flags2.0?long reply_to:flags.3?MessageReplyHeader date:int message:string media:flags.9?MessageMedia reply_markup:flags.6?ReplyMarkup entities:flags.7?Vector<MessageEntity> views:flags.10?int forwards:flags.10?int replies:flags.23?MessageReplies edit_date:flags.15?int post_author:flags.16?string grouped_id:flags.17?long reactions:flags.20?MessageReactions restriction_reason:flags.22?Vector<RestrictionReason> ttl_period:flags.25?int quick_reply_shortcut_id:flags.30?int effect:flags2.2?long factcheck:flags2.3?FactCheck report_delivery_until_date:flags2.5?int paid_message_stars:flags2.6?long suggested_post:flags2.7?SuggestedPost schedule_repeat_period:flags2.10?int summary_from_language:flags2.11?string = Message;
- messageMediaDice#3f7ee58b value:int emoticon:string = MessageMedia;
+ messageMediaDice#8cbec07 flags:# value:int emoticon:string game_outcome:flags.0?messages.EmojiGameOutcome = MessageMedia;
```

[`message`](../../constructor/message/README.md) , [`messageMediaDice`](../../constructor/messageMediaDice/README.md)

## Types `+2`

### Added 2

[`messages.EmojiGameInfo`](../../type/messages.EmojiGameInfo/README.md) , [`messages.EmojiGameOutcome`](../../type/messages.EmojiGameOutcome/README.md)
