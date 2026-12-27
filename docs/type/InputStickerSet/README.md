[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputStickerSet

# InputStickerSet

Represents a stickerset

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputStickerSet/](https://tl.liveproto.dev/type/InputStickerSet/)
* Telegram docs : [core.telegram.org/type/InputStickerSet](https://core.telegram.org/type/InputStickerSet)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputStickerSetEmpty`](../../constructor/inputStickerSetEmpty/README.md) | `#ffb62b95` | Empty constructor |
| [`inputStickerSetID`](../../constructor/inputStickerSetID/README.md) | `#9de7a269` | Stickerset by ID |
| [`inputStickerSetShortName`](../../constructor/inputStickerSetShortName/README.md) | `#861cc8a0` | Stickerset by short name, from a stickerset deep link |
| [`inputStickerSetAnimatedEmoji`](../../constructor/inputStickerSetAnimatedEmoji/README.md) | `#028703c8` | Animated emojis stickerset |
| [`inputStickerSetDice`](../../constructor/inputStickerSetDice/README.md) | `#e67f520e` | Used for fetching animated dice stickers |
| [`inputStickerSetAnimatedEmojiAnimations`](../../constructor/inputStickerSetAnimatedEmojiAnimations/README.md) | `#0cde3739` | Animated emoji reaction stickerset (contains animations to play when a user clicks on a given animated emoji) |
| [`inputStickerSetPremiumGifts`](../../constructor/inputStickerSetPremiumGifts/README.md) | `#c88b3b02` | Stickers to show when receiving a gifted Telegram Premium subscription |
| [`inputStickerSetEmojiGenericAnimations`](../../constructor/inputStickerSetEmojiGenericAnimations/README.md) | `#04c4d4ce` | Generic animation stickerset containing animations to play when reacting to messages using a normal emoji without a custom animation |
| [`inputStickerSetEmojiDefaultStatuses`](../../constructor/inputStickerSetEmojiDefaultStatuses/README.md) | `#29d0f5ee` | Default custom emoji status stickerset |
| [`inputStickerSetEmojiDefaultTopicIcons`](../../constructor/inputStickerSetEmojiDefaultTopicIcons/README.md) | `#44c1f8e9` | Default custom emoji stickerset for forum topic icons |
| [`inputStickerSetEmojiChannelDefaultStatuses`](../../constructor/inputStickerSetEmojiChannelDefaultStatuses/README.md) | `#49748553` | Default custom emoji status stickerset for channel statuses |
| [`inputStickerSetTonGifts`](../../constructor/inputStickerSetTonGifts/README.md) | `#1cf671a0` | TON gifts stickerset |

## Signature

```tl
inputStickerSetEmpty#ffb62b95 = InputStickerSet;
inputStickerSetID#9de7a269 id:long access_hash:long = InputStickerSet;
inputStickerSetShortName#861cc8a0 short_name:string = InputStickerSet;
inputStickerSetAnimatedEmoji#28703c8 = InputStickerSet;
inputStickerSetDice#e67f520e emoticon:string = InputStickerSet;
inputStickerSetAnimatedEmojiAnimations#cde3739 = InputStickerSet;
inputStickerSetPremiumGifts#c88b3b02 = InputStickerSet;
inputStickerSetEmojiGenericAnimations#4c4d4ce = InputStickerSet;
inputStickerSetEmojiDefaultStatuses#29d0f5ee = InputStickerSet;
inputStickerSetEmojiDefaultTopicIcons#44c1f8e9 = InputStickerSet;
inputStickerSetEmojiChannelDefaultStatuses#49748553 = InputStickerSet;
inputStickerSetTonGifts#1cf671a0 = InputStickerSet;
```

## Used by

### Accepted by 10

[`channels.setEmojiStickers`](../../method/channels.setEmojiStickers/README.md) , [`channels.setStickers`](../../method/channels.setStickers/README.md) , [`messages.getStickerSet`](../../method/messages.getStickerSet/README.md) , [`messages.installStickerSet`](../../method/messages.installStickerSet/README.md) , [`messages.toggleStickerSets`](../../method/messages.toggleStickerSets/README.md) , [`messages.uninstallStickerSet`](../../method/messages.uninstallStickerSet/README.md) , [`stickers.addStickerToSet`](../../method/stickers.addStickerToSet/README.md) , [`stickers.deleteStickerSet`](../../method/stickers.deleteStickerSet/README.md) , [`stickers.renameStickerSet`](../../method/stickers.renameStickerSet/README.md) , [`stickers.setStickerSetThumb`](../../method/stickers.setStickerSetThumb/README.md)

### Contained in 6

[`channelAdminLogEventActionChangeEmojiStickerSet`](../../constructor/channelAdminLogEventActionChangeEmojiStickerSet/README.md) , [`channelAdminLogEventActionChangeStickerSet`](../../constructor/channelAdminLogEventActionChangeStickerSet/README.md) , [`documentAttributeCustomEmoji`](../../constructor/documentAttributeCustomEmoji/README.md) , [`documentAttributeSticker`](../../constructor/documentAttributeSticker/README.md) , [`inputStickerSetThumb`](../../constructor/inputStickerSetThumb/README.md) , [`videoSizeStickerMarkup`](../../constructor/videoSizeStickerMarkup/README.md)

## Layer history

* [Layer 29](../../layer/29/README.md) : Added
