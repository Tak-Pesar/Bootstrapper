[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / saveDefaultSendAs

# messages.saveDefaultSendAs

Change the default peer that should be used when sending messages, reactions, poll votes to a specific group

```tl
messages.saveDefaultSendAs#ccfddf96 peer:InputPeer send_as:InputPeer = Bool;
```

* ID : `#ccfddf96`
* Schema : API , Layer 233
* Added : [Layer 135](../../layer/135/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.saveDefaultSendAs/](https://tl.liveproto.dev/method/messages.saveDefaultSendAs/)
* Telegram docs : [core.telegram.org/method/messages.saveDefaultSendAs](https://core.telegram.org/method/messages.saveDefaultSendAs)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Group |
| `send_as` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The default peer that should be used when sending messages to the group |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_INVALID` | The provided channel is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `SEND_AS_PEER_INVALID` | You can't send messages as the specified peer |

## Related

[`messages.setDefaultReaction`](../../method/messages.setDefaultReaction/README.md) , [`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.getDefaultTagReactions`](../../method/messages.getDefaultTagReactions/README.md) , [`messages.setDefaultHistoryTTL`](../../method/messages.setDefaultHistoryTTL/README.md) , [`messages.editChatDefaultBannedRights`](../../method/messages.editChatDefaultBannedRights/README.md)

## Layer history

* [Layer 135](../../layer/135/README.md) : Added
