[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleAutotranslation

# channels.toggleAutotranslation

Toggle autotranslation in a channel, for all users: see here for more info

```tl
channels.toggleAutotranslation#167fc0a1 channel:InputChannel enabled:Bool = Updates;
```

* ID : `#167fc0a1`
* Schema : API , Layer 233
* Added : [Layer 203](../../layer/203/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleAutotranslation/](https://tl.liveproto.dev/method/channels.toggleAutotranslation/)
* Telegram docs : [core.telegram.org/method/channels.toggleAutotranslation](https://core.telegram.org/method/channels.toggleAutotranslation)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | The channel where to toggle autotranslation |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Whether to enable or disable autotranslation |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |

## Layer history

* [Layer 203](../../layer/203/README.md) : Added
