BX.namespace('BX.Ketmon');
BX.Ketmon.Kanban = function () {};

BX.Ketmon.Kanban.prototype = {
    initialize: function (params) {
        console.log('params', params)
        let dateFormat = params.dateFormat;
        let original = BX.CRM.Kanban.Item.prototype.renderLayout;
        let self = this;
        BX.CRM.Kanban.Item.prototype.renderLayout = function () {
            let result = original.apply(this);
            if (this.id > 0) {
                self.changeDateFormat(this, dateFormat);
            }
            return result;
        };
    },
    changeDateFormat: function (item, dateFormat) {
        console.log('item', item);
        let date, time;
        [date, time] = item.data.dateCreate.split(' ');
        let second, minute, hour, day, month, year;
        [day, month, year] = date.split('.');
        [hour, minute, second] = time.split(':');
        let dateCreate = new Date(Number(year), Number(month) - 1, Number(day), Number(hour), Number(minute), Number(second));


        console.log('dateCreate', );
        let format;
        if (dateFormat === 'classic') {
            format = 'd.m.Y H:i';
        } else {
            format = [
                ["s" , "sago"],
                ["H", "Hago"],
                ["d365", "dago"],
                ["-", ""]
            ];
        }
        item.date.innerText = BX.date.format(format, dateCreate);
    }
};
BX.Ketmon.Kanban._self = null;
BX.Ketmon.Kanban.getInstance = function () {
    if (!this._self) {
        this._self = new BX.Ketmon.Kanban();
    }
    return this._self;
};
BX.Ketmon.Kanban.getInstance();
