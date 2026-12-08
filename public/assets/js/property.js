'use strict';

// Ignore responses for selections the user has already changed.
let propertyLocationVersion = 0;
let propertyVendorVersion = 0;
let propertyPendingRequests = 0;

function propertyRequest(options) {
    propertyPendingRequests++;
    $('.request-loader').addClass('show');
    return $.ajax(Object.assign({ timeout: 20000 }, options, {
        complete: function () {
            propertyPendingRequests--;
            if (propertyPendingRequests === 0) $('.request-loader').removeClass('show');
        }
    }));
}

function propertyOptions(selector, items, contentKey, emptyLabel) {
    const select = $(selector).empty();
    items.forEach(function (item) {
        const content = contentKey ? item[contentKey] : item;
        if (content) select.append($('<option></option>').val(item.id).text(contentKey ? content.name : item.username));
    });
    if (!select.find('option').length) {
        select.append($('<option></option>').val('').text(emptyLabel));
    }
    select.trigger('change.select2');
}

function propertyCities(stateId, version) {
    propertyOptions('.city_id', [], null, 'Please Select');
    if (!stateId) return;
    propertyRequest({
        type: 'GET', url: cityUrl, data: { state_id: stateId },
        success: function (data) {
            if (version !== propertyLocationVersion) return;
            $('.city').show();
            propertyOptions('.city_id', data.cities || [], 'city_content', 'No City Found');
        },
        error: function () {
            if (version !== propertyLocationVersion) return;
            $('.city').show();
            propertyOptions('.city_id', [], null, 'Unable to load cities. Please select the region again.');
        }
    });
}

$(document).ready(function () {
    $('.js-example-basic-single3').select2();
    $('.js-example-basic-single2').select2({ placeholder: 'Select Amenities' });

    $('.country').on('change', function () {
        const version = ++propertyLocationVersion;
        const id = $(this).val();
        propertyOptions('.state_id', [], null, 'Please Select');
        propertyOptions('.city_id', [], null, 'Please Select');
        if (!id) return;
        propertyRequest({
            type: 'GET', url: stateUrl, data: { id: id },
            success: function (data) {
                if (version !== propertyLocationVersion) return;
                const states = data.states || [];
                if (states.length) {
                    $('.state').show();
                    propertyOptions('.state_id', states, 'state_content', 'No State Found');
                    propertyCities($('.state_id').val(), version);
                } else {
                    $('.state').hide();
                    $('.city').show();
                    propertyOptions('.city_id', data.cities || [], 'city_content', 'No City Found');
                }
            },
            error: function () {
                if (version !== propertyLocationVersion) return;
                $('.state').show();
                $('.city').show();
                propertyOptions('.state_id', [], null, 'Unable to load regions. Please select the country again.');
            }
        });
    });

    $('.vendor').on('change', function () {
        const version = ++propertyVendorVersion;
        const id = $(this).val();
        propertyOptions('.agent_id', [], null, 'Please Select');
        $('.agent').addClass('d-none');
        if (id === '' || id == null) return;
        propertyRequest({
            type: 'GET', url: agentUrl, data: { vendor_id: id },
            success: function (data) {
                if (version !== propertyVendorVersion) return;
                const agents = data.agents || [];
                propertyOptions('.agent_id', [], null, 'Please Select');
                agents.forEach(function (agent) {
                    $('.agent_id').append($('<option></option>').val(agent.id).text(agent.username));
                });
                if (agents.length) $('.agent').removeClass('d-none');
                $('.agent_id').trigger('change.select2');
            },
            error: function () {
                if (version !== propertyVendorVersion) return;
                $('.agent').removeClass('d-none');
                propertyOptions('.agent_id', [], null, 'Unable to load agents. Please select the vendor again.');
            }
        });
    });
});

function getCities(e) {
    propertyCities($(e.target).val(), ++propertyLocationVersion);
}
