[Overview](../../README.md) / [Types](../../types.md) / [contacts](../../types.md#contacts) / ImportedContacts

# contacts.ImportedContacts

Object contains info on successfully imported contacts

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/contacts.ImportedContacts/](https://tl.liveproto.dev/type/contacts.ImportedContacts/)
* Telegram docs : [core.telegram.org/type/contacts.ImportedContacts](https://core.telegram.org/type/contacts.ImportedContacts)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`contacts.importedContacts`](../../constructor/contacts.importedContacts/README.md) | `#77d01c3b` | Info on successfully imported contacts |

## Signature

```tl
contacts.importedContacts#77d01c3b imported:Vector<ImportedContact> popular_invites:Vector<PopularContact> retry_contacts:Vector<long> users:Vector<User> = contacts.ImportedContacts;
```

## Used by

### Returned by 1

[`contacts.importContacts`](../../method/contacts.importContacts/README.md)

## Layer history

* [Layer 14](../../layer/14/README.md) : Added
