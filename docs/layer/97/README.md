[Overview](../../README.md) / [Layers](../../layers.md) / Layer 97

# Layer 97

Compared with layer 96

* Date : 2019-03-24
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/6d1193a751e2b2651d0459a306a25c728ac6fa71/Telegram/Resources/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 96](../../layer/96/README.md)
* Next : [Layer 98](../../layer/98/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/97/](https://tl.liveproto.dev/layer/97/)

## Methods `+3 ~1`

### Added 3

```diff
+ messages.getEmojiKeywords#35a0e062 lang_code:string = EmojiKeywordsDifference;
+ messages.getEmojiKeywordsDifference#1508b6af lang_code:string from_version:int = EmojiKeywordsDifference;
+ messages.getEmojiURL#d5b10c26 lang_code:string = EmojiURL;
```

[`messages.getEmojiKeywords`](../../method/messages.getEmojiKeywords/README.md) , [`messages.getEmojiKeywordsDifference`](../../method/messages.getEmojiKeywordsDifference/README.md) , [`messages.getEmojiURL`](../../method/messages.getEmojiURL/README.md)

### Changed 1

```diff
- messages.deleteHistory#1c015b09 flags:# just_clear:flags.0?true peer:InputPeer max_id:int = messages.AffectedHistory;
+ messages.deleteHistory#1c015b09 flags:# just_clear:flags.0?true revoke:flags.1?true peer:InputPeer max_id:int = messages.AffectedHistory;
```

[`messages.deleteHistory`](../../method/messages.deleteHistory/README.md)

## Constructors `+8 ~2`

### Added 8

```diff
+ emojiKeyword#d5b3b9f9 keyword:string emoticons:Vector<string> = EmojiKeyword;
+ emojiKeywordDeleted#236df622 keyword:string emoticons:Vector<string> = EmojiKeyword;
+ emojiKeywordsDifference#5cc761bd lang_code:string from_version:int version:int keywords:Vector<EmojiKeyword> = EmojiKeywordsDifference;
+ emojiURL#a575739d url:string = EmojiURL;
+ inputPrivacyKeyForwards#a4dd4c08 = InputPrivacyKey;
+ inputPrivacyKeyProfilePhoto#5719bacc = InputPrivacyKey;
+ privacyKeyForwards#69ec56a3 = PrivacyKey;
+ privacyKeyProfilePhoto#96151fed = PrivacyKey;
```

[`emojiKeyword`](../../constructor/emojiKeyword/README.md) , [`emojiKeywordDeleted`](../../constructor/emojiKeywordDeleted/README.md) , [`emojiKeywordsDifference`](../../constructor/emojiKeywordsDifference/README.md) , [`emojiURL`](../../constructor/emojiURL/README.md) , [`inputPrivacyKeyForwards`](../../constructor/inputPrivacyKeyForwards/README.md) , [`inputPrivacyKeyProfilePhoto`](../../constructor/inputPrivacyKeyProfilePhoto/README.md) , [`privacyKeyForwards`](../../constructor/privacyKeyForwards/README.md) , [`privacyKeyProfilePhoto`](../../constructor/privacyKeyProfilePhoto/README.md)

### Changed 2

```diff
- messageFwdHeader#559ebe6d flags:# from_id:flags.0?int date:int channel_id:flags.1?int channel_post:flags.2?int post_author:flags.3?string saved_from_peer:flags.4?Peer saved_from_msg_id:flags.4?int = MessageFwdHeader;
+ messageFwdHeader#ec338270 flags:# from_id:flags.0?int from_name:flags.5?string date:int channel_id:flags.1?int channel_post:flags.2?int post_author:flags.3?string saved_from_peer:flags.4?Peer saved_from_msg_id:flags.4?int = MessageFwdHeader;
- stickerSet#5585a139 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string count:int hash:int = StickerSet;
+ stickerSet#6a90bcb7 flags:# archived:flags.1?true official:flags.2?true masks:flags.3?true installed_date:flags.0?int id:long access_hash:long title:string short_name:string thumb:flags.4?PhotoSize count:int hash:int = StickerSet;
```

[`messageFwdHeader`](../../constructor/messageFwdHeader/README.md) , [`stickerSet`](../../constructor/stickerSet/README.md)

## Types `+3`

### Added 3

[`EmojiKeyword`](../../type/EmojiKeyword/README.md) , [`EmojiKeywordsDifference`](../../type/EmojiKeywordsDifference/README.md) , [`EmojiURL`](../../type/EmojiURL/README.md)
