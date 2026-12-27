[Overview](../../README.md) / [Types](../../types.md) / [phone](../../types.md#phone) / GroupCallStars

# phone.GroupCallStars

Contains a live story's total donations and top donors, see paid live story donations

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/phone.GroupCallStars/](https://tl.liveproto.dev/type/phone.GroupCallStars/)
* Telegram docs : [core.telegram.org/type/phone.GroupCallStars](https://core.telegram.org/type/phone.GroupCallStars)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`phone.groupCallStars`](../../constructor/phone.groupCallStars/README.md) | `#9d1dbd26` | Contains a live story's total donations and top donors, see paid live story donations |

## Signature

```tl
phone.groupCallStars#9d1dbd26 total_stars:long top_donors:Vector<GroupCallDonor> chats:Vector<Chat> users:Vector<User> = phone.GroupCallStars;
```

## Used by

### Returned by 1

[`phone.getGroupCallStars`](../../method/phone.getGroupCallStars/README.md)

## Layer history

* [Layer 217](../../layer/217/README.md) : Added
