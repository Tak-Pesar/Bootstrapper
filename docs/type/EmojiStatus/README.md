[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / EmojiStatus

# EmojiStatus

Emoji status

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/EmojiStatus/](https://tl.liveproto.dev/type/EmojiStatus/)
* Telegram docs : [core.telegram.org/type/EmojiStatus](https://core.telegram.org/type/EmojiStatus)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) | `#2de11aae` | No emoji status is set |
| [`emojiStatus`](../../constructor/emojiStatus/README.md) | `#e7ff068a` | An emoji status |
| [`emojiStatusCollectible`](../../constructor/emojiStatusCollectible/README.md) | `#7184603b` | An owned or hosted collectible gift as emoji status |
| [`inputEmojiStatusCollectible`](../../constructor/inputEmojiStatusCollectible/README.md) | `#07141dbf` | An owned or hosted collectible gift as emoji status: can only be used in account.updateEmojiStatus, is never returned by the API |

## Signature

```tl
emojiStatusEmpty#2de11aae = EmojiStatus;
emojiStatus#e7ff068a flags:# document_id:long until:flags.0?int = EmojiStatus;
emojiStatusCollectible#7184603b flags:# collectible_id:long document_id:long title:string slug:string pattern_document_id:long center_color:int edge_color:int pattern_color:int text_color:int until:flags.0?int = EmojiStatus;
inputEmojiStatusCollectible#7141dbf flags:# collectible_id:long until:flags.0?int = EmojiStatus;
```

## Used by

### Accepted by 3

[`account.updateEmojiStatus`](../../method/account.updateEmojiStatus/README.md) , [`bots.updateUserEmojiStatus`](../../method/bots.updateUserEmojiStatus/README.md) , [`channels.updateEmojiStatus`](../../method/channels.updateEmojiStatus/README.md)

### Contained in 5

[`account.emojiStatuses`](../../constructor/account.emojiStatuses/README.md) , [`channel`](../../constructor/channel/README.md) , [`channelAdminLogEventActionChangeEmojiStatus`](../../constructor/channelAdminLogEventActionChangeEmojiStatus/README.md) , [`updateUserEmojiStatus`](../../constructor/updateUserEmojiStatus/README.md) , [`user`](../../constructor/user/README.md)

## Layer history

* [Layer 145](../../layer/145/README.md) : Added
