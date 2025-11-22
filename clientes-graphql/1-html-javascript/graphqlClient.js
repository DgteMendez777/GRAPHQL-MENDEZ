// Simple GraphQL helper (attaches to window.GraphQLClient)
(function (global) {
    const API_URL = 'http://127.0.0.1:8000/graphql';

    async function graphqlRequest(query, variables = {}, token = null) {
        const headers = { 'Content-Type': 'application/json' };
        if (token) headers['Authorization'] = `Bearer ${token}`;

        const res = await fetch(API_URL, {
            method: 'POST',
            headers,
            body: JSON.stringify({ query, variables })
        });

        const json = await res.json();
        if (json.errors) {
            const message = Array.isArray(json.errors) ? json.errors[0].message : String(json.errors);
            throw new Error(message);
        }
        return json.data;
    }

    async function login(email, password) {
        const query = `query Login($email: String!, $password: String!) { login(email: $email, password: $password) }`;
        const data = await graphqlRequest(query, { email, password });
        return data.login;
    }

    async function getPersonas(token) {
        const query = `query { personas { id nombres apellidos ci direccion telefono email } }`;
        const data = await graphqlRequest(query, {}, token);
        return data.personas;
    }

    async function createPersona(input, token) {
        const mutation = `mutation CreatePersona($nombres: String!, $apellidos: String!, $ci: String!, $direccion: String, $telefono: String, $email: String) { createPersona(nombres: $nombres, apellidos: $apellidos, ci: $ci, direccion: $direccion, telefono: $telefono, email: $email) { id nombres apellidos ci } }`;
        const data = await graphqlRequest(mutation, input, token);
        return data.createPersona;
    }

    async function updatePersona(input, token) {
        const mutation = `mutation UpdatePersona($id: Int!, $nombres: String, $apellidos: String, $ci: String, $direccion: String, $telefono: String, $email: String) { updatePersona(id: $id, nombres: $nombres, apellidos: $apellidos, ci: $ci, direccion: $direccion, telefono: $telefono, email: $email) { id nombres apellidos } }`;
        const data = await graphqlRequest(mutation, input, token);
        return data.updatePersona;
    }

    async function deletePersona(id, token) {
        const mutation = `mutation DeletePersona($id: Int!) { deletePersona(id: $id) }`;
        const data = await graphqlRequest(mutation, { id }, token);
        return data.deletePersona;
    }

    global.GraphQLClient = {
        graphqlRequest,
        login,
        getPersonas,
        createPersona,
        updatePersona,
        deletePersona
    };
})(window);
