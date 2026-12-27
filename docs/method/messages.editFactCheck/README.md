[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / editFactCheck

# messages.editFactCheck

Edit/create a fact-check on a message

```tl
messages.editFactCheck#589ee75 peer:InputPeer msg_id:int text:TextWithEntities = Updates;
```

* ID : `#0589ee75`
* Schema : API , Layer 233
* Added : [Layer 181](../../layer/181/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.editFactCheck/](https://tl.liveproto.dev/method/messages.editFactCheck/)
* Telegram docs : [core.telegram.org/method/messages.editFactCheck](https://core.telegram.org/method/messages.editFactCheck)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Peer where the message was sent |
| `msg_id` | `int` | Required | Message ID |
| `text` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Required | Fact-check (maximum UTF-8 length specified in appConfig.factcheck\_length\_limit) |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `CHAT_ACTION_FORBIDDEN` | You cannot execute this action |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.deleteFactCheck`](../../method/messages.deleteFactCheck/README.md) , [`messages.getFactCheck`](../../method/messages.getFactCheck/README.md)

## Layer history

* [Layer 181](../../layer/181/README.md) : Added
