[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / acceptContact

# contacts.acceptContact

If the add contact action bar is active, add that user as contact

```tl
contacts.acceptContact#f831a20f id:InputUser = Updates;
```

* ID : `#f831a20f`
* Schema : API , Layer 233
* Added : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.acceptContact/](https://tl.liveproto.dev/method/contacts.acceptContact/)
* Telegram docs : [core.telegram.org/method/contacts.acceptContact](https://core.telegram.org/method/contacts.acceptContact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | The user to add as contact |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CONTACT_ADD_MISSING` | Contact to add is missing |
| 400 | `CONTACT_ID_INVALID` | The provided contact ID is invalid |
| 400 | `CONTACT_REQ_MISSING` | Missing contact request |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.importContacts`](../../method/contacts.importContacts/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`contacts.updateContactNote`](../../method/contacts.updateContactNote/README.md) , [`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md)

## Layer history

* [Layer 102](../../layer/102/README.md) : Added
