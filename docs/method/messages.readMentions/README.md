[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / readMentions

# messages.readMentions

Mark mentions as read; can be used in forums but cannot be used in monoforums

```tl
messages.readMentions#36e5bf4d flags:# peer:InputPeer top_msg_id:flags.0?int = messages.AffectedHistory;
```

* ID : `#36e5bf4d`
* Schema : API , Layer 233
* Added : [Layer 72](../../layer/72/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.readMentions/](https://tl.liveproto.dev/method/messages.readMentions/)
* Telegram docs : [core.telegram.org/method/messages.readMentions](https://core.telegram.org/method/messages.readMentions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Dialog |
| `top_msg_id` | `int` | Optional `flags.0` | Mark as read only mentions within the specified forum topic (except for monoforums) |

## Result

[`messages.AffectedHistory`](../../type/messages.AffectedHistory/README.md)

Constructors that can be returned : [`messages.affectedHistory`](../../constructor/messages.affectedHistory/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.getUnreadMentions`](../../method/messages.getUnreadMentions/README.md)

## Layer history

* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Added
