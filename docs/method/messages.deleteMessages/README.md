[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / deleteMessages

# messages.deleteMessages

Deletes messages by their identifiers

```tl
messages.deleteMessages#e58e95d2 flags:# revoke:flags.0?true id:Vector<int> = messages.AffectedMessages;
```

* ID : `#e58e95d2`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.deleteMessages/](https://tl.liveproto.dev/method/messages.deleteMessages/)
* Telegram docs : [core.telegram.org/method/messages.deleteMessages](https://core.telegram.org/method/messages.deleteMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `revoke` | `true` | Flag `flags.0` | Whether to delete messages for all participants of the chat |
| `id` | `Vector<int>` | Required | Message ID list |

## Result

[`messages.AffectedMessages`](../../type/messages.AffectedMessages/README.md)

Constructors that can be returned : [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `BOT_ACCESS_FORBIDDEN` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| 400 | `BUSINESS_CONNECTION_INVALID` | The connection\_id passed to the wrapping [invokeWithBusinessConnection](../../method/invokeWithBusinessConnection/README.md) call is invalid |
| 403 | `MESSAGE_DELETE_FORBIDDEN` | You can't delete one of the messages you tried to delete, most likely because it is a service message |
| 400 | `MESSAGE_ID_INVALID` | The provided message id is invalid |
| 400 | `SELF_DELETE_RESTRICTED` | Business bots can't delete messages just for the user, revoke must be set |

## Related

[`messages.deleteScheduledMessages`](../../method/messages.deleteScheduledMessages/README.md) , [`messages.deleteQuickReplyMessages`](../../method/messages.deleteQuickReplyMessages/README.md) , [`messages.editMessage`](../../method/messages.editMessage/README.md) , [`messages.forwardMessages`](../../method/messages.forwardMessages/README.md) , [`messages.getMessages`](../../method/messages.getMessages/README.md) , [`messages.receivedMessages`](../../method/messages.receivedMessages/README.md) , [`messages.sendMessage`](../../method/messages.sendMessage/README.md) , [`messages.clickSponsoredMessage`](../../method/messages.clickSponsoredMessage/README.md)

## Layer history

* [Layer 62](../../layer/62/README.md) : Changed
* [Layer 25](../../layer/25/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
