[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteFactCheck

# messages.deleteFactCheck

Delete a fact-check from a message

```tl
messages.deleteFactCheck#d1da940c peer:InputPeer msg_id:int = Updates;
```

* ID : `#d1da940c`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteFactCheck/](https://tl.liveproto.dev/method/messages.deleteFactCheck/)
* Telegram docs : [core.telegram.org/method/messages.deleteFactCheck](https://core.telegram.org/method/messages.deleteFactCheck)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the message was sent |
| `msg_id` | `int` | Required | Message ID |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `CHAT_ACTION_FORBIDDEN` | You cannot execute this action |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.editFactCheck`](../../method/messages.editFactCheck/README.md) , [`messages.getFactCheck`](../../method/messages.getFactCheck/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
