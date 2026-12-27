[Overview](../../README.md) / [Types](../../types.md) / [contacts](../../types.md#contacts) / Contacts

# contacts.Contacts

Info on the current user's contact list

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/contacts.Contacts/](https://tl.liveproto.dev/type/contacts.Contacts/)
* Telegram docs : [core.telegram.org/type/contacts.Contacts](https://core.telegram.org/type/contacts.Contacts)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contacts.contactsNotModified`](../../constructor/contacts.contactsNotModified/README.md) | `#b74ba9d2` | Contact list on the server is the same as the list on the client |
| [`contacts.contacts`](../../constructor/contacts.contacts/README.md) | `#eae87e42` | The current user's contact list and info on users |

## Signature

```tl
contacts.contactsNotModified#b74ba9d2 = contacts.Contacts;
contacts.contacts#eae87e42 contacts:Vector<Contact> saved_count:int users:Vector<User> = contacts.Contacts;
```

## Used by

### Returned by 1

[`contacts.getContacts`](../../method/contacts.getContacts/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
