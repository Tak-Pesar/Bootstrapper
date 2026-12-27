[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputEmojiStatusCollectible

# inputEmojiStatusCollectible

An owned or hosted collectible gift as emoji status: can only be used in [account.updateEmojiStatus](../../method/account.updateEmojiStatus/README.md), is never returned by the API

```tl
inputEmojiStatusCollectible#7141dbf flags:# collectible_id:long until:flags.0?int = EmojiStatus;
```

* ID : `#07141dbf`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputEmojiStatusCollectible/](https://tl.liveproto.dev/constructor/inputEmojiStatusCollectible/)
* Telegram docs : [core.telegram.org/constructor/inputEmojiStatusCollectible](https://core.telegram.org/constructor/inputEmojiStatusCollectible)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `collectible_id` | `long` | Required | ID of the collectible (from [starGiftUnique](../../constructor/starGiftUnique/README.md).id) |
| `until` | `int` | Optional `flags.0` | If set, the emoji status will be active until the specified unixtime |

## Type

[`EmojiStatus`](../../type/EmojiStatus/README.md)

Other constructors of this type : [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiStatusCollectible`](../../constructor/emojiStatusCollectible/README.md)

## Related

[`emojiStatusCollectible`](../../constructor/emojiStatusCollectible/README.md) , [`emojiStatus`](../../constructor/emojiStatus/README.md) , [`emojiStatusEmpty`](../../constructor/emojiStatusEmpty/README.md) , [`inputCollectiblePhone`](../../constructor/inputCollectiblePhone/README.md) , [`inputCollectibleUsername`](../../constructor/inputCollectibleUsername/README.md) , [`inputPeerColorCollectible`](../../constructor/inputPeerColorCollectible/README.md) , [`updateUserEmojiStatus`](../../constructor/updateUserEmojiStatus/README.md) , [`inputPrivacyKeyStatusTimestamp`](../../constructor/inputPrivacyKeyStatusTimestamp/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
