[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / searchSentMedia

# messages.searchSentMedia

```tl
messages.searchSentMedia#107e31a0 q:string filter:MessagesFilter limit:int = messages.Messages;
```

* ID : `#107e31a0`
* Schema : API , Layer 233
* Added : [Layer 139](../../layer/139/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.searchSentMedia/](https://tl.liveproto.dev/method/messages.searchSentMedia/)
* Telegram docs : [core.telegram.org/method/messages.searchSentMedia](https://core.telegram.org/method/messages.searchSentMedia)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `q` | `string` | Required | Optional search query |
| `filter` | [`MessagesFilter`](../../type/MessagesFilter/README.md) | Required | Message filter |
| `limit` | `int` | Required | Maximum number of results to return (max 100) |

## Result

[`messages.Messages`](../../type/messages.Messages/README.md)

Constructors that can be returned : [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.messagesNotModified`](../../constructor/messages.messagesNotModified/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |

## Related

[`messages.sendMedia`](../../method/messages.sendMedia/README.md) , [`messages.uploadMedia`](../../method/messages.uploadMedia/README.md) , [`messages.getExtendedMedia`](../../method/messages.getExtendedMedia/README.md) , [`messages.sendMultiMedia`](../../method/messages.sendMultiMedia/README.md) , [`messages.uploadImportedMedia`](../../method/messages.uploadImportedMedia/README.md)

## Layer history

* [Layer 139](../../layer/139/README.md) : Added
