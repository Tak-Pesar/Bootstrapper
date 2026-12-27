[Overview](../../README.md) / [Constructors](../../constructors.md) / [contacts](../../constructors.md#contacts) / importedContacts

# contacts.importedContacts

Info on successfully imported contacts

```tl
contacts.importedContacts#77d01c3b imported:Vector<ImportedContact> popular_invites:Vector<PopularContact> retry_contacts:Vector<long> users:Vector<User> = contacts.ImportedContacts;
```

* ID : `#77d01c3b`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contacts.importedContacts/](https://tl.liveproto.dev/constructor/contacts.importedContacts/)
* Telegram docs : [core.telegram.org/constructor/contacts.importedContacts](https://core.telegram.org/constructor/contacts.importedContacts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `imported` | `Vector<`[`ImportedContact`](../../type/ImportedContact/README.md)`>` | Required | List of successfully imported contacts |
| `popular_invites` | `Vector<`[`PopularContact`](../../type/PopularContact/README.md)`>` | Required | Popular contacts |
| `retry_contacts` | `Vector<long>` | Required | List of contact ids that could not be imported due to system limitation and will need to be imported at a later date |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | List of users |

## Type

[`contacts.ImportedContacts`](../../type/contacts.ImportedContacts/README.md)

## Related

[`contacts.contacts`](../../constructor/contacts.contacts/README.md) , [`contacts.contactBirthdays`](../../constructor/contacts.contactBirthdays/README.md) , [`contacts.contactsNotModified`](../../constructor/contacts.contactsNotModified/README.md)

## Layer history

* [Layer 69](../../layer/69/README.md) : Changed
* [Layer 13](../../layer/13/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
