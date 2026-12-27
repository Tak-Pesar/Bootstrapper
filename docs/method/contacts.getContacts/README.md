[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / getContacts

# contacts.getContacts

Returns the current user's contact list

```tl
contacts.getContacts#5dd69e12 hash:long = contacts.Contacts;
```

* ID : `#5dd69e12`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.getContacts/](https://tl.liveproto.dev/method/contacts.getContacts/)
* Telegram docs : [core.telegram.org/method/contacts.getContacts](https://core.telegram.org/method/contacts.getContacts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `hash` | `long` | Required | Hash used for caching, for more info click here.Note that the hash is computed using the usual algorithm, passing to the algorithm first the previously returned [contacts.contacts](../../constructor/contacts.contacts/README.md).saved\_count field, then max 100000 sorted user IDs from the contact list, including the ID of the currently logged in user if it is saved as a contact. Example: tdlib implementation |

## Result

[`contacts.Contacts`](../../type/contacts.Contacts/README.md)

Constructors that can be returned : [`contacts.contactsNotModified`](../../constructor/contacts.contactsNotModified/README.md) , [`contacts.contacts`](../../constructor/contacts.contacts/README.md)

## Related

[`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md) , [`contacts.acceptContact`](../../method/contacts.acceptContact/README.md) , [`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`contacts.importContacts`](../../method/contacts.importContacts/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`contacts.updateContactNote`](../../method/contacts.updateContactNote/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
