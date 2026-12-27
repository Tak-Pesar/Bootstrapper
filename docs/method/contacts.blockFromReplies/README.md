[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / blockFromReplies

# contacts.blockFromReplies

Stop getting notifications about discussion replies of a certain user in @replies

```tl
contacts.blockFromReplies#29a8962c flags:# delete_message:flags.0?true delete_history:flags.1?true report_spam:flags.2?true msg_id:int = Updates;
```

* ID : `#29a8962c`
* Schema : API , Layer 233
* Added : [Layer 119](../../layer/119/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.blockFromReplies/](https://tl.liveproto.dev/method/contacts.blockFromReplies/)
* Telegram docs : [core.telegram.org/method/contacts.blockFromReplies](https://core.telegram.org/method/contacts.blockFromReplies)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `delete_message` | `true` | Flag `flags.0` | Whether to delete the specified message as well |
| `delete_history` | `true` | Flag `flags.1` | Whether to delete all @replies messages from this user as well |
| `report_spam` | `true` | Flag `flags.2` | Whether to also report this user for spam |
| `msg_id` | `int` | Required | ID of the message in the @replies chat |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`contacts.block`](../../method/contacts.block/README.md)

## Layer history

* [Layer 119](../../layer/119/README.md) : Added
