[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / addContact

# contacts.addContact

Add an existing telegram user as contact

```tl
contacts.addContact#d9ba2e54 flags:# add_phone_privacy_exception:flags.0?true id:InputUser first_name:string last_name:string phone:string note:flags.1?TextWithEntities = Updates;
```

* ID : `#d9ba2e54`
* Schema : API , Layer 233
* Added : [Layer 102](../../layer/102/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.addContact/](https://tl.liveproto.dev/method/contacts.addContact/)
* Telegram docs : [core.telegram.org/method/contacts.addContact](https://core.telegram.org/method/contacts.addContact)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `add_phone_privacy_exception` | `true` | Flag `flags.0` | Allow the other user to see our phone number? |
| `id` | [`InputUser`](../../type/InputUser/README.md) | Required | Telegram ID of the other user |
| `first_name` | `string` | Required | First name |
| `last_name` | `string` | Required | Last name |
| `phone` | `string` | Required | User's phone number, may be omitted to simply add the user to the contact list, without a phone number |
| `note` | [`TextWithEntities`](../../type/TextWithEntities/README.md) | Optional `flags.1` | A private note for this contact, only visible to us; see here for more info on contact notes |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNEL_PRIVATE` | You haven't joined this channel/supergroup |
| 400 | `CONTACT_ID_INVALID` | The provided contact ID is invalid |
| 400 | `CONTACT_NAME_EMPTY` | Contact name empty |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |

## Related

[`contacts.acceptContact`](../../method/contacts.acceptContact/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.importContacts`](../../method/contacts.importContacts/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`contacts.updateContactNote`](../../method/contacts.updateContactNote/README.md) , [`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md)

## Layer history

* [Layer 216](../../layer/216/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Added
