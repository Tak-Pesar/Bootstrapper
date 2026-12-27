[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getSendAs

# channels.getSendAs

Obtains a list of peers that can be displayed as the sender in a specific context. With for\_live\_stories, returns peers that may author live story in-call messages

```tl
channels.getSendAs#e785a43f flags:# for_paid_reactions:flags.0?true for_live_stories:flags.1?true peer:InputPeer = channels.SendAsPeers;
```

* ID : `#e785a43f`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getSendAs/](https://tl.liveproto.dev/method/channels.getSendAs/)
* Telegram docs : [core.telegram.org/method/channels.getSendAs](https://core.telegram.org/method/channels.getSendAs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `for_paid_reactions` | `true` | Flag `flags.0` | If set, fetches the list of peers that can be used to send paid reactions to messages of a specific peer |
| `for_live_stories` | `true` | Flag `flags.1` | Fetch the peers that may be passed to [phone.sendGroupCallMessage](../../method/phone.sendGroupCallMessage/README.md).send\_as to comment or react in a live story |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The target peer; when for\_live\_stories is set, the peer that owns the live story |

## Result

[`channels.SendAsPeers`](../../type/channels.SendAsPeers/README.md)

Constructors that can be returned : [`channels.sendAsPeers`](../../constructor/channels.sendAsPeers/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`channels.toggleViewForumAsMessages`](../../method/channels.toggleViewForumAsMessages/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Changed
* [Layer 199](../../layer/199/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Added
