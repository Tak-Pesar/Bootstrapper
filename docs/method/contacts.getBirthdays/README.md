[Overview](../../README.md) / [Methods](../../methods.md) / [contacts](../../methods.md#contacts) / getBirthdays

# contacts.getBirthdays

Fetch all users with birthdays that fall within +1/-1 days, relative to the current day: this method should be invoked by clients every 6-8 hours, and if the result is non-empty, it should be used to appropriately update locally cached birthday information in user.birthday

```tl
contacts.getBirthdays#daeda864 = contacts.ContactBirthdays;
```

* ID : `#daeda864`
* Schema : API , Layer 233
* Added : [Layer 177](../../layer/177/README.md)
* LiveProto TL : [tl.liveproto.dev/method/contacts.getBirthdays/](https://tl.liveproto.dev/method/contacts.getBirthdays/)
* Telegram docs : [core.telegram.org/method/contacts.getBirthdays](https://core.telegram.org/method/contacts.getBirthdays)

## Result

[`contacts.ContactBirthdays`](../../type/contacts.ContactBirthdays/README.md)

Constructors that can be returned : [`contacts.contactBirthdays`](../../constructor/contacts.contactBirthdays/README.md)

## Layer history

* [Layer 177](../../layer/177/README.md) : Added
