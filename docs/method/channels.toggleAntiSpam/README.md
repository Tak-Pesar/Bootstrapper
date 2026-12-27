[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / toggleAntiSpam

# channels.toggleAntiSpam

Enable or disable the native antispam system

```tl
channels.toggleAntiSpam#68f3e4eb channel:InputChannel enabled:Bool = Updates;
```

* ID : `#68f3e4eb`
* Schema : API , Layer 233
* Added : [Layer 150](../../layer/150/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.toggleAntiSpam/](https://tl.liveproto.dev/method/channels.toggleAntiSpam/)
* Telegram docs : [core.telegram.org/method/channels.toggleAntiSpam](https://core.telegram.org/method/channels.toggleAntiSpam)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `channel` | [`InputChannel`](../../type/InputChannel/README.md) | Required | Supergroup ID. The specified supergroup must have at least telegram\_antispam\_group\_size\_min members to enable antispam functionality, as specified by the client configuration parameters |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Enable or disable the native antispam system |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |

## Related

[`channels.reportAntiSpamFalsePositive`](../../method/channels.reportAntiSpamFalsePositive/README.md) , [`channels.reportSpam`](../../method/channels.reportSpam/README.md)

## Layer history

* [Layer 150](../../layer/150/README.md) : Added
