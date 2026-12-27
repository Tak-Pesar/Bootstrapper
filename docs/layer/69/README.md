[Overview](../../README.md) / [Layers](../../layers.md) / Layer 69

# Layer 69

Compared with layer 68

* Source : [DrKLO/Telegram](https://raw.githubusercontent.com/DrKLO/Telegram/21bdbae716ea9dc8f6fddad2a1833d75dbe5c523/TMessagesProj_AppTests/tlscheme/69.json)
* Files : `69.json`
* Previous : [Layer 68](../../layer/68/README.md)
* Next : [Layer 70](../../layer/70/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/69/](https://tl.liveproto.dev/layer/69/)

Layer 69 is only archived as the JSON schema that Telegram Android ships , so both layers are compared in that JSON schema

## Constructors `+1 ~1`

### Added 1

```diff
+ popularContact#5ce14175 client_id:long importers:int = PopularContact;
```

[`popularContact`](../../constructor/popularContact/README.md)

### Changed 1

```diff
- contacts.importedContacts#ad524315 imported:Vector<ImportedContact> retry_contacts:Vector<long> users:Vector<User> = contacts.ImportedContacts;
+ contacts.importedContacts#77d01c3b imported:Vector<ImportedContact> popular_invites:Vector<PopularContact> retry_contacts:Vector<long> users:Vector<User> = contacts.ImportedContacts;
```

[`contacts.importedContacts`](../../constructor/contacts.importedContacts/README.md)

## Types `+1`

### Added 1

[`PopularContact`](../../type/PopularContact/README.md)
