[Overview](../../README.md) / [Constructors](../../constructors.md) / [contacts](../../constructors.md#contacts) / contacts

# contacts.contacts

The current user's contact list and info on users

```tl
contacts.contacts#eae87e42 contacts:Vector<Contact> saved_count:int users:Vector<User> = contacts.Contacts;
```

* ID : `#eae87e42`
* Schema : API , Layer 233
* Added : [Layer 14](../../layer/14/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/contacts.contacts/](https://tl.liveproto.dev/constructor/contacts.contacts/)
* Telegram docs : [core.telegram.org/constructor/contacts.contacts](https://core.telegram.org/constructor/contacts.contacts)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `contacts` | `Vector<`[`Contact`](../../type/Contact/README.md)`>` | Required | Contact list |
| `saved_count` | `int` | Required | Number of contacts that were saved successfully |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | User list |

## Type

[`contacts.Contacts`](../../type/contacts.Contacts/README.md)

Other constructors of this type : [`contacts.contactsNotModified`](../../constructor/contacts.contactsNotModified/README.md)

## Related

[`contacts.contactBirthdays`](../../constructor/contacts.contactBirthdays/README.md) , [`contacts.importedContacts`](../../constructor/contacts.importedContacts/README.md) , [`contacts.contactsNotModified`](../../constructor/contacts.contactsNotModified/README.md)

## Layer history

* [Layer 71](../../layer/71/README.md) : Changed
* [Layer 14](../../layer/14/README.md) : Added
