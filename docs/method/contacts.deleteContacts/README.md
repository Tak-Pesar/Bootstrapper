[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / deleteContacts

# contacts.deleteContacts

Deletes several contacts from the list

```tl
contacts.deleteContacts#96a0e00 id:Vector<InputUser> = Updates;
```

* ID : `#096a0e00`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.deleteContacts/](https://tl.liveproto.dev/method/contacts.deleteContacts/)
* Telegram docs : [core.telegram.org/method/contacts.deleteContacts](https://core.telegram.org/method/contacts.deleteContacts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Required | User ID list |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`contacts.acceptContact`](../../method/contacts.acceptContact/README.md) , [`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.importContacts`](../../method/contacts.importContacts/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`contacts.updateContactNote`](../../method/contacts.updateContactNote/README.md) , [`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md)

## Layer history

* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
