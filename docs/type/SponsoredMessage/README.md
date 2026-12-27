[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / SponsoredMessage

# SponsoredMessage

A sponsored message

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/SponsoredMessage/](https://tl.liveproto.dev/type/SponsoredMessage/)
* Telegram docs : [core.telegram.org/type/SponsoredMessage](https://core.telegram.org/type/SponsoredMessage)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`sponsoredMessage`](../../constructor/sponsoredMessage/README.md) | `#7dbf8673` | A sponsored message |

## Signature

```tl
sponsoredMessage#7dbf8673 flags:# recommended:flags.5?true can_report:flags.12?true random_id:bytes url:string title:string message:string entities:flags.1?Vector<MessageEntity> photo:flags.6?Photo media:flags.14?MessageMedia color:flags.13?PeerColor button_text:string sponsor_info:flags.7?string additional_info:flags.8?string min_display_duration:flags.15?int max_display_duration:flags.15?int = SponsoredMessage;
```

## Used by

### Contained in 1

[`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md)

## Layer history

* [Layer 132](../../layer/132/README.md) : Added
