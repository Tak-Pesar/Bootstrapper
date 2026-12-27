[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / updateColor

# channels.updateColor

Update the accent color and background custom emoji of a channel

```tl
channels.updateColor#d8aa3671 flags:# for_profile:flags.1?true channel:InputChannel color:flags.2?int background_emoji_id:flags.0?long = Updates;
```

* ID : `#d8aa3671`
* Schema : API , Layer 233
* Added : [Layer 166](../../layer/166/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.updateColor/](https://tl.liveproto.dev/method/channels.updateColor/)
* Telegram docs : [core.telegram.org/method/channels.updateColor](https://core.telegram.org/method/channels.updateColor)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `for_profile` | `true` | Flag `flags.1` | Whether to change the accent color emoji pattern of the profile page; otherwise, the accent color and emoji pattern of messages will be changed. Channels can change both message and profile palettes; supergroups can only change the profile palette, of course after reaching the appropriate boost level |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Channel whose accent color should be changed |
| `color` | `int` | Optional `flags.2` | ID of the accent color palette to use (not RGB24, see here for more info); if not set, the default palette is used |
| `background_emoji_id` | `long` | Optional `flags.0` | Custom emoji ID used in the accent color pattern |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOOSTS_REQUIRED` | The specified channel must first be boosted by its users in order to perform this action |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Layer history

* [Layer 168](../../layer/168/README.md) : Changed
* [Layer 166](../../layer/166/README.md) : Added
