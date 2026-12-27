[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / importContacts

# contacts.importContacts

Imports contacts: saves a full list on the server, adds already registered contacts to the contact list, returns added contacts and their info

```tl
contacts.importContacts#2c800be5 contacts:Vector<InputContact> = contacts.ImportedContacts;
```

* ID : `#2c800be5`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.importContacts/](https://tl.liveproto.dev/method/contacts.importContacts/)
* Telegram docs : [core.telegram.org/method/contacts.importContacts](https://core.telegram.org/method/contacts.importContacts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `contacts` | `Vector<`[`InputContact`](../../type/InputContact/README.md)`>` | Required | List of contacts to import |

## Result

[`contacts.ImportedContacts`](../../type/contacts.ImportedContacts/README.md)

Constructors that can be returned : [`contacts.importedContacts`](../../constructor/contacts.importedContacts/README.md)

## Related

[`contacts.importContactToken`](../../method/contacts.importContactToken/README.md) , [`contacts.acceptContact`](../../method/contacts.acceptContact/README.md) , [`contacts.addContact`](../../method/contacts.addContact/README.md) , [`contacts.deleteContacts`](../../method/contacts.deleteContacts/README.md) , [`contacts.getContacts`](../../method/contacts.getContacts/README.md) , [`contacts.exportContactToken`](../../method/contacts.exportContactToken/README.md) , [`contacts.updateContactNote`](../../method/contacts.updateContactNote/README.md) , [`contacts.getContactIDs`](../../method/contacts.getContactIDs/README.md)

## Layer history

* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
