[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / PostAddress

# PostAddress

Shipping address

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/PostAddress/](https://tl.liveproto.dev/type/PostAddress/)
* Telegram docs : [core.telegram.org/type/PostAddress](https://core.telegram.org/type/PostAddress)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`postAddress`](../../constructor/postAddress/README.md) | `#1e8caaeb` | Shipping address |

## Signature

```tl
postAddress#1e8caaeb street_line1:string street_line2:string city:string state:string country_iso2:string post_code:string = PostAddress;
```

## Used by

### Contained in 2

[`paymentRequestedInfo`](../../constructor/paymentRequestedInfo/README.md) , [`updateBotShippingQuery`](../../constructor/updateBotShippingQuery/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
